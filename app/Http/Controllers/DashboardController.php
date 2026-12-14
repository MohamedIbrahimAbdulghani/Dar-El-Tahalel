<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\SupplierPurchase;
use App\Models\Transaction;
use App\Models\User;
use App\Repositories\DashboardRepository;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

/**
 * Renders the authenticated dashboard home page and live-update JSON endpoints.
 */
class DashboardController extends Controller
{
    /**
     * Inject the dashboard repository and notification presenter.
     */
    public function __construct(
        private readonly DashboardRepository $dashboard,
        private readonly NotificationController $notifications,
    ) {}

    /**
     * Display the dashboard home page.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $data = [];

        if ($user !== null && $user->hasRole(UserRole::Owner->value)) {
            $data['ownerStats'] = $this->dashboard->getOwnerOverview();
        }

        return view('dashboard.index', $data);
    }

    /**
     * Return live pulse data: unread notifications, newly arrived notifications,
     * and resource version markers permitted for the authenticated user.
     */
    public function pulse(Request $request): JsonResponse
    {
        $user = $request->user();
        $unreadCount = $user->unreadNotifications()->count();

        $sinceParam = $request->string('since')->toString();
        $newNotifications = [];
        $latestNotification = $user->notifications()->latest()->first();

        if ($sinceParam !== '') {
            try {
                $since = Carbon::parse($sinceParam);
                $newNotifications = $user->notifications()
                    ->where('created_at', '>', $since)
                    ->latest()
                    ->limit(5)
                    ->get()
                    ->map(fn (DatabaseNotification $n): array => $this->notifications->present($n))
                    ->values()
                    ->all();
            } catch (\Throwable) {
                $newNotifications = [];
            }
        }

        $markers = [
            'notifications' => $this->buildMarker(
                $user->notifications()->count(),
                $user->notifications()->max('updated_at')
            ),
        ];

        if ($user->can('home-visits.view')) {
            $markers['home_visits'] = $this->buildMarker(
                HomeVisit::query()->count(),
                HomeVisit::query()->max('updated_at')
            );
        }

        if ($user->can('contact-messages.view')) {
            $markers['contact_messages'] = $this->buildMarker(
                ContactMessage::query()->count(),
                ContactMessage::query()->max('updated_at')
            );
        }

        if ($user->can('users.view')) {
            $markers['users'] = $this->buildMarker(
                User::query()->count(),
                User::query()->max('updated_at')
            );
        }

        if ($user->can('transactions.view')) {
            $markers['transactions'] = $this->buildMarker(
                Transaction::query()->count(),
                Transaction::query()->max('updated_at')
            );
        }

        if ($user->can('inventory.view')) {
            $markers['inventory_items'] = $this->buildMarker(
                InventoryItem::query()->count(),
                InventoryItem::query()->max('updated_at')
            );
            $markers['stock_movements'] = $this->buildMarker(
                StockMovement::query()->count(),
                StockMovement::query()->max('updated_at')
            );
        }

        if ($user->can('customers.view')) {
            $markers['customers'] = $this->buildMarker(
                Customer::query()->count(),
                Customer::query()->max('updated_at')
            );
        }

        if ($user->can('services.view')) {
            $markers['services'] = $this->buildMarker(
                Service::query()->count(),
                Service::query()->max('updated_at')
            );
        }

        if ($user->can('campaigns.view')) {
            $markers['campaigns'] = $this->buildMarker(
                Campaign::query()->count(),
                Campaign::query()->max('updated_at')
            );
        }

        if ($user->can('suppliers.view')) {
            $markers['suppliers'] = $this->buildMarker(
                Supplier::query()->count(),
                Supplier::query()->max('updated_at')
            );
        }

        if ($user->can('supplier-purchases.view')) {
            $markers['supplier_purchases'] = $this->buildMarker(
                SupplierPurchase::query()->count(),
                SupplierPurchase::query()->max('updated_at')
            );
        }

        if ($user->can('settings.view')) {
            $markers['settings'] = $this->buildMarker(
                Setting::query()->count(),
                Setting::query()->max('updated_at')
            );
        }

        if ($user->hasRole(UserRole::Owner->value)) {
            $markers['owner_overview'] = implode('|', [
                $markers['home_visits'] ?? '',
                $markers['transactions'] ?? '',
                $markers['inventory_items'] ?? '',
                $markers['contact_messages'] ?? '',
            ]);
        }

        return response()->json([
            'unread_count' => $unreadCount,
            'badge_text' => $unreadCount > 9 ? '9+' : (string) $unreadCount,
            'new_notifications' => $newNotifications,
            'cursor' => $latestNotification?->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'markers' => $markers,
        ]);
    }

    /**
     * Return fresh owner overview stats, chart series, and lists as JSON.
     */
    public function ownerOverview(): JsonResponse
    {
        $stats = $this->dashboard->getOwnerOverview();

        return response()->json([
            'today_bookings_count' => $stats['today_bookings_count'],
            'month_income' => $stats['month_income'],
            'month_expenses' => $stats['month_expenses'],
            'month_net_profit' => $stats['month_net_profit'],
            'has_month_transactions' => $stats['has_month_transactions'],
            'low_stock_count' => $stats['low_stock_count'],
            'unread_messages_count' => $stats['unread_messages_count'],
            'cash_flow_chart' => $stats['cash_flow_chart'],
            'latest_bookings' => $stats['latest_bookings']->map(function (HomeVisit $booking): array {
                $statusValue = $booking->status?->value ?? 'pending';

                return [
                    'id' => $booking->id,
                    'customer_name' => $booking->customer?->name ?? '—',
                    'customer_phone' => $booking->customer?->phone ?? '',
                    'scheduled_at' => $booking->scheduled_at?->format('Y-m-d H:i') ?? '—',
                    'status_value' => $statusValue,
                    'status_label' => __('ui.components.statuses.' . $statusValue),
                    'show_url' => route('home-visits.show', $booking),
                ];
            })->values(),
            'low_stock_items' => $stats['low_stock_items']->map(function (InventoryItem $item): array {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'stock_level_text' => __('ui.dashboard_home.stock_level', [
                        'qty' => number_format((float) $item->quantity, 2),
                        'min' => number_format((float) $item->min_quantity, 2),
                        'unit' => $item->unit,
                    ]),
                    'show_url' => route('inventory-items.show', $item),
                ];
            })->values(),
        ]);
    }

    /**
     * Build a compact version marker from a table's row count and latest updated_at.
     */
    private function buildMarker(int $count, mixed $latestUpdatedAt): string
    {
        return $count . ':' . ($latestUpdatedAt !== null ? (string) $latestUpdatedAt : '0');
    }
}
