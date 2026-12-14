<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Notifications\ExpiringSoonNotification;
use App\Notifications\HomeVisitAssignedNotification;
use App\Notifications\HomeVisitCompletedNotification;
use App\Notifications\LowStockNotification;
use App\Notifications\NewContactMessageNotification;
use App\Notifications\NewHomeVisitNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Manages the per-user database notification center.
 */
class NotificationController extends Controller
{
    /**
     * Display the paginated notifications center with status filters.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->string('filter', 'all')->toString();
        if (! in_array($filter, ['all', 'unread', 'read'], true)) {
            $filter = 'all';
        }

        $query = $user->notifications()->latest();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filter === 'read') {
            $query->whereNotNull('read_at');
        }

        $notifications = $query->paginate(15)->withQueryString();
        $notifications->through(fn (DatabaseNotification $notification): array => $this->present($notification));

        return view('dashboard.notifications.index', [
            'notifications' => $notifications,
            'filter' => $filter,
            'unreadCount' => $user->unreadNotifications()->count(),
            'readCount' => $user->readNotifications()->count(),
            'totalCount' => $user->notifications()->count(),
        ]);
    }

    /**
     * Return a lightweight JSON feed of unread count and the latest 8 notifications.
     */
    public function feed(Request $request): JsonResponse
    {
        $user = $request->user();
        $unreadCount = $user->unreadNotifications()->count();
        $latest = $user->notifications()->latest()->limit(8)->get();

        return response()->json([
            'unread_count' => $unreadCount,
            'badge_text' => $unreadCount > 9 ? '9+' : (string) $unreadCount,
            'items' => $latest->map(fn (DatabaseNotification $notification): array => $this->present($notification))->values(),
        ]);
    }

    /**
     * Display a single notification's details and mark it as read unless kept unread.
     */
    public function show(Request $request, DatabaseNotification $notification): View
    {
        Gate::authorize('view', $notification);

        if (! $notification->read() && ! $request->boolean('keep_unread')) {
            $notification->markAsRead();
            $notification->refresh();
        }

        return view('dashboard.notifications.show', [
            'notification' => $notification,
            'item' => $this->present($notification),
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Request $request, DatabaseNotification $notification): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $notification);

        $notification->markAsRead();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.notifications.marked_read_success'),
            ]);
        }

        return back()->with('success', __('ui.notifications.marked_read_success'));
    }

    /**
     * Mark a single notification as unread.
     */
    public function markAsUnread(Request $request, DatabaseNotification $notification): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $notification);

        $notification->markAsUnread();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.notifications.marked_unread_success'),
            ]);
        }

        if ($request->boolean('from_show')) {
            return redirect()
                ->route('notifications.show', ['notification' => $notification->id, 'keep_unread' => 1])
                ->with('success', __('ui.notifications.marked_unread_success'));
        }

        return back()->with('success', __('ui.notifications.marked_unread_success'));
    }

    /**
     * Mark all unread notifications for the authenticated user as read.
     */
    public function markAllRead(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.notifications.marked_all_read_success'),
            ]);
        }

        return back()->with('success', __('ui.notifications.marked_all_read_success'));
    }

    /**
     * Delete all read notifications for the authenticated user.
     */
    public function deleteRead(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->readNotifications()->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.notifications.deleted_read_success'),
            ]);
        }

        return back()->with('success', __('ui.notifications.deleted_read_success'));
    }

    /**
     * Delete a single notification.
     */
    public function destroy(Request $request, DatabaseNotification $notification): RedirectResponse|JsonResponse
    {
        Gate::authorize('delete', $notification);

        $notification->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.notifications.deleted_success'),
            ]);
        }

        return redirect()
            ->route('notifications.index')
            ->with('success', __('ui.notifications.deleted_success'));
    }

    /**
     * Normalize any supported database notification into a localized presentation array.
     *
     * @return array<string, mixed>
     */
    public function present(DatabaseNotification $notification): array
    {
        $data = is_array($notification->data) ? $notification->data : [];
        $typeKey = $this->resolveTypeKey($notification, $data);

        [$icon, $colorClass] = match ($typeKey) {
            'new_booking' => ['fa-house-medical', 'text-brand-blue'],
            'home_visit_completed' => ['fa-circle-check', 'text-brand-green'],
            'home_visit_assigned' => ['fa-user-check', 'text-brand-blue'],
            'new_contact_message' => ['fa-envelope-open-text', 'text-brand-green'],
            'low_stock' => ['fa-triangle-exclamation', 'text-warning'],
            'expiring_soon' => ['fa-hourglass-half', 'text-danger'],
            default => ['fa-bell', 'text-brand-blue'],
        };

        [$title, $message] = $this->resolveTexts($typeKey, $data);

        return [
            'id' => $notification->id,
            'type_key' => $typeKey,
            'type_label' => __('ui.notifications.types.' . $typeKey),
            'icon' => $icon,
            'color_class' => $colorClass,
            'title' => $title,
            'message' => $message,
            'related_url' => $data['url'] ?? null,
            'show_url' => route('notifications.show', $notification),
            'is_read' => $notification->read(),
            'relative_time' => $notification->created_at?->diffForHumans() ?? '—',
            'formatted_time' => $notification->created_at?->format('Y-m-d H:i') ?? '—',
            'created_at_iso' => $notification->created_at?->toIso8601String(),
        ];
    }

    /**
     * Determine the canonical notification type key.
     *
     * @param array<string, mixed> $data
     */
    private function resolveTypeKey(DatabaseNotification $notification, array $data): string
    {
        if (isset($data['type']) && is_string($data['type'])) {
            return $data['type'];
        }

        return match ($notification->type) {
            NewHomeVisitNotification::class => 'new_booking',
            HomeVisitCompletedNotification::class => 'home_visit_completed',
            HomeVisitAssignedNotification::class => 'home_visit_assigned',
            NewContactMessageNotification::class => 'new_contact_message',
            LowStockNotification::class => 'low_stock',
            ExpiringSoonNotification::class => 'expiring_soon',
            default => 'general',
        };
    }

    /**
     * Resolve localized title and message from lang files using stored notification data.
     *
     * @param array<string, mixed> $data
     * @return array{0: string, 1: string}
     */
    private function resolveTexts(string $typeKey, array $data): array
    {
        return match ($typeKey) {
            'new_booking' => [
                __('ui.notifications.new_booking_title'),
                __('ui.notifications.new_booking_message', [
                    'customer' => (string) ($data['customer_name'] ?? '—'),
                    'date' => (string) ($data['scheduled_at'] ?? '—'),
                ]),
            ],
            'home_visit_completed' => [
                __('ui.notifications.home_visit_completed_title'),
                __('ui.notifications.home_visit_completed_message', [
                    'user' => (string) ($data['completed_by_name'] ?? '—'),
                    'customer' => (string) ($data['customer_name'] ?? '—'),
                    'date' => (string) ($data['scheduled_at'] ?? '—'),
                    'amount' => (string) ($data['total_amount'] ?? '0.00'),
                ]),
            ],
            'home_visit_assigned' => [
                __('ui.notifications.home_visit_assigned_title'),
                __('ui.notifications.home_visit_assigned_message', [
                    'customer' => (string) ($data['customer_name'] ?? '—'),
                    'phone' => (string) ($data['customer_phone'] ?? '—'),
                    'address' => (string) ($data['address'] ?? '—'),
                    'date' => (string) ($data['scheduled_at'] ?? '—'),
                    'tests' => $this->formatServicesList($data['services'] ?? []),
                    'notes' => filled($data['notes'] ?? null) ? (string) $data['notes'] : __('ui.home_visits.no_notes'),
                ]),
            ],
            'new_contact_message' => [
                __('ui.notifications.new_contact_message_title'),
                __('ui.notifications.new_contact_message_body', [
                    'name' => (string) ($data['sender_name'] ?? '—'),
                ]),
            ],
            'low_stock' => [
                __('ui.notifications.low_stock_title'),
                __('ui.notifications.low_stock_message', [
                    'item' => (string) ($data['item_name'] ?? '—'),
                    'qty' => (string) ($data['quantity'] ?? '0'),
                    'unit' => (string) ($data['unit'] ?? ''),
                ]),
            ],
            'expiring_soon' => [
                __('ui.notifications.expiring_soon_title'),
                __('ui.notifications.expiring_soon_message', [
                    'item' => (string) ($data['item_name'] ?? '—'),
                    'date' => (string) ($data['expiry_date'] ?? '—'),
                ]),
            ],
            default => [
                (string) ($data['title'] ?? __('ui.notifications.types.general')),
                (string) ($data['message'] ?? ''),
            ],
        };
    }

    /**
     * Format stored service items into a localized comma-separated test list.
     *
     * @param mixed $services
     */
    private function formatServicesList(mixed $services): string
    {
        if (! is_array($services) || $services === []) {
            return '—';
        }

        $isRtl = app()->getLocale() === 'ar';

        $names = array_filter(array_map(function ($service) use ($isRtl): ?string {
            if (! is_array($service)) {
                return null;
            }

            $name = $isRtl
                ? ($service['name_ar'] ?? $service['name_en'] ?? null)
                : ($service['name_en'] ?? $service['name_ar'] ?? null);

            return is_string($name) && $name !== '' ? $name : null;
        }, $services));

        return $names !== [] ? implode(', ', $names) : '—';
    }
}
