<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\TransactionType;
use App\Models\ContactMessage;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

/**
 * Provides aggregated database statistics for the owner dashboard.
 */
class DashboardRepository
{
    /**
     * Get all overview metrics, chart series, and lists for the owner dashboard.
     *
     * @return array{
     *     today_bookings_count: int,
     *     month_income: float,
     *     month_expenses: float,
     *     month_net_profit: float,
     *     has_month_transactions: bool,
     *     low_stock_count: int,
     *     unread_messages_count: int,
     *     cash_flow_chart: array{
     *         labels: list<string>,
     *         income: list<float>,
     *         expenses: list<float>,
     *         has_data: bool
     *     },
     *     latest_bookings: Collection<int, HomeVisit>,
     *     low_stock_items: Collection<int, InventoryItem>
     * }
     */
    public function getOwnerOverview(): array
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $todayBookingsCount = HomeVisit::query()
            ->whereDate('scheduled_at', $today)
            ->count();

        $monthIncome = (float) Transaction::query()
            ->where('type', TransactionType::Income->value)
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('amount');

        $monthExpenses = (float) Transaction::query()
            ->where('type', TransactionType::Expense->value)
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('amount');

        $hasMonthTransactions = Transaction::query()
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->exists();

        $lowStockCount = InventoryItem::query()
            ->whereColumn('quantity', '<=', 'min_quantity')
            ->count();

        $unreadMessagesCount = ContactMessage::query()
            ->where('is_read', false)
            ->count();

        $latestBookings = HomeVisit::query()
            ->with(['customer', 'services'])
            ->latest('scheduled_at')
            ->take(5)
            ->get();

        $lowStockItems = InventoryItem::query()
            ->with('supplier')
            ->whereColumn('quantity', '<=', 'min_quantity')
            ->orderBy('quantity')
            ->take(5)
            ->get();

        return [
            'today_bookings_count' => $todayBookingsCount,
            'month_income' => $monthIncome,
            'month_expenses' => $monthExpenses,
            'month_net_profit' => $monthIncome - $monthExpenses,
            'has_month_transactions' => $hasMonthTransactions,
            'low_stock_count' => $lowStockCount,
            'unread_messages_count' => $unreadMessagesCount,
            'cash_flow_chart' => $this->getLastSixMonthsCashFlow(),
            'latest_bookings' => $latestBookings,
            'low_stock_items' => $lowStockItems,
        ];
    }

    /**
     * Build income vs. expenses series for the last 6 months.
     *
     * @return array{
     *     labels: list<string>,
     *     income: list<float>,
     *     expenses: list<float>,
     *     has_data: bool
     * }
     */
    private function getLastSixMonthsCashFlow(): array
    {
        $labels = [];
        $income = [];
        $expenses = [];
        $hasData = false;

        for ($offset = 5; $offset >= 0; $offset--) {
            $month = Carbon::now()->startOfMonth()->subMonths($offset);
            $start = $month->copy()->startOfMonth()->toDateString();
            $end = $month->copy()->endOfMonth()->toDateString();

            $monthIncome = (float) Transaction::query()
                ->where('type', TransactionType::Income->value)
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');

            $monthExpenses = (float) Transaction::query()
                ->where('type', TransactionType::Expense->value)
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');

            if ($monthIncome > 0 || $monthExpenses > 0) {
                $hasData = true;
            }

            $labels[] = $month->locale(app()->getLocale())->translatedFormat('M Y');
            $income[] = $monthIncome;
            $expenses[] = $monthExpenses;
        }

        return [
            'labels' => $labels,
            'income' => $income,
            'expenses' => $expenses,
            'has_data' => $hasData,
        ];
    }
}
