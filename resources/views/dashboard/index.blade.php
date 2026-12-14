@extends('layouts.dashboard')

@section('title', __('ui.sidebar.dashboard'))
@section('page_title', __('ui.sidebar.dashboard'))

@section('content')
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h4 fw-bold mb-1">{{ __('ui.dashboard_home.welcome') }}, {{ auth()->user()->name }}</h2>
            <p class="text-muted-brand mb-0">
                @role('owner')
                    {{ __('ui.dashboard_home.owner_subtitle') }}
                @else
                    {{ __('ui.dashboard_home.subtitle') }}
                @endrole
            </p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-lab-outline btn-sm">
            <i class="fa-solid fa-globe me-1"></i>
            {{ __('ui.dashboard_home.view_website') }}
        </a>
    </div>
</div>

@role('owner')
    @php
        $stats = $ownerStats ?? [];
        $currency = __('ui.public.currency');
        $todayBookingsCount = (int) ($stats['today_bookings_count'] ?? 0);
        $monthIncome = (float) ($stats['month_income'] ?? 0);
        $monthExpenses = (float) ($stats['month_expenses'] ?? 0);
        $monthNetProfit = (float) ($stats['month_net_profit'] ?? 0);
        $hasMonthTransactions = (bool) ($stats['has_month_transactions'] ?? false);
        $lowStockCount = (int) ($stats['low_stock_count'] ?? 0);
        $unreadMessagesCount = (int) ($stats['unread_messages_count'] ?? 0);
        $cashFlowChart = $stats['cash_flow_chart'] ?? ['labels' => [], 'income' => [], 'expenses' => [], 'has_data' => false];
        $latestBookings = $stats['latest_bookings'] ?? collect();
        $lowStockItems = $stats['low_stock_items'] ?? collect();
    @endphp

    {{-- Owner Stat Cards --}}
    <div class="row g-3 mb-4">
        {{-- Today's Bookings --}}
        <div class="col-sm-6 col-xl-4">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <span class="text-muted-brand small fw-semibold">{{ __('ui.dashboard_home.today_bookings') }}</span>
                    <span class="btn-icon-surface text-brand-blue flex-shrink-0">
                        <i class="fa-solid fa-calendar-day"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1" id="statTodayBookings">{{ number_format($todayBookingsCount) }}</div>
                <div class="small text-muted-brand">
                    @if ($todayBookingsCount === 0)
                        {{ __('ui.dashboard_home.empty_today_bookings') }}
                    @else
                        <a href="{{ route('home-visits.index') }}" class="text-decoration-none fw-semibold">
                            {{ __('ui.dashboard_home.view_all') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- This Month's Income --}}
        <div class="col-sm-6 col-xl-4">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <span class="text-muted-brand small fw-semibold">{{ __('ui.dashboard_home.month_income') }}</span>
                    <span class="btn-icon-surface text-brand-green flex-shrink-0">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </span>
                </div>
                <div class="h3 fw-bold text-brand-green mb-1" id="statMonthIncome">
                    {{ number_format($monthIncome, 2) }} <small class="fs-6 fw-normal">{{ $currency }}</small>
                </div>
                <div class="small text-muted-brand">
                    @if (! $hasMonthTransactions || $monthIncome == 0.0)
                        {{ __('ui.dashboard_home.empty_month_income') }}
                    @else
                        {{ __('ui.dashboard_home.current_month') }}
                    @endif
                </div>
            </div>
        </div>

        {{-- This Month's Expenses --}}
        <div class="col-sm-6 col-xl-4">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <span class="text-muted-brand small fw-semibold">{{ __('ui.dashboard_home.month_expenses') }}</span>
                    <span class="btn-icon-surface text-danger flex-shrink-0">
                        <i class="fa-solid fa-arrow-trend-down"></i>
                    </span>
                </div>
                <div class="h3 fw-bold text-danger mb-1" id="statMonthExpenses">
                    {{ number_format($monthExpenses, 2) }} <small class="fs-6 fw-normal">{{ $currency }}</small>
                </div>
                <div class="small text-muted-brand">
                    @if (! $hasMonthTransactions || $monthExpenses == 0.0)
                        {{ __('ui.dashboard_home.empty_month_expenses') }}
                    @else
                        {{ __('ui.dashboard_home.current_month') }}
                    @endif
                </div>
            </div>
        </div>

        {{-- Net Profit --}}
        <div class="col-sm-6 col-xl-4">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <span class="text-muted-brand small fw-semibold">{{ __('ui.dashboard_home.net_profit') }}</span>
                    <span class="btn-icon-surface text-brand-blue flex-shrink-0">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </span>
                </div>
                <div class="h3 fw-bold {{ $monthNetProfit >= 0 ? 'text-brand-blue' : 'text-danger' }} mb-1" id="statNetProfit">
                    {{ number_format($monthNetProfit, 2) }} <small class="fs-6 fw-normal">{{ $currency }}</small>
                </div>
                <div class="small text-muted-brand">
                    @if (! $hasMonthTransactions)
                        {{ __('ui.dashboard_home.empty_net_profit') }}
                    @else
                        {{ __('ui.dashboard_home.income_minus_expenses') }}
                    @endif
                </div>
            </div>
        </div>

        {{-- Low-Stock Items Count --}}
        <div class="col-sm-6 col-xl-4">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <span class="text-muted-brand small fw-semibold">{{ __('ui.dashboard_home.low_stock_count') }}</span>
                    <span class="btn-icon-surface text-warning flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1" id="statLowStock">{{ number_format($lowStockCount) }}</div>
                <div class="small text-muted-brand">
                    @if ($lowStockCount === 0)
                        {{ __('ui.dashboard_home.empty_low_stock') }}
                    @else
                        <a href="{{ route('inventory-items.index') }}" class="text-decoration-none fw-semibold">
                            {{ __('ui.dashboard_home.review_inventory') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Unread Contact Messages --}}
        <div class="col-sm-6 col-xl-4">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-3 mb-2">
                    <span class="text-muted-brand small fw-semibold">{{ __('ui.dashboard_home.unread_messages') }}</span>
                    <span class="btn-icon-surface text-brand-blue flex-shrink-0">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1" id="statUnreadMessages">{{ number_format($unreadMessagesCount) }}</div>
                <div class="small text-muted-brand">
                    @if ($unreadMessagesCount === 0)
                        {{ __('ui.dashboard_home.empty_unread_messages') }}
                    @else
                        <a href="{{ route('contact-messages.index') }}" class="text-decoration-none fw-semibold">
                            {{ __('ui.dashboard_home.view_messages') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Income vs Expenses Chart (Last 6 Months) --}}
    <div class="lab-card p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h3 class="h5 fw-bold mb-1">{{ __('ui.dashboard_home.chart_title') }}</h3>
                <p class="text-muted-brand small mb-0">{{ __('ui.dashboard_home.chart_subtitle') }}</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-lab-outline">
                {{ __('ui.sidebar.transactions') }}
            </a>
        </div>

        @if (! $cashFlowChart['has_data'])
            <div class="text-center py-5">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-brand-blue mb-3" style="width: 56px; height: 56px;">
                    <i class="fa-solid fa-chart-column fa-lg"></i>
                </div>
                <h4 class="h6 fw-bold mb-1">{{ __('ui.dashboard_home.chart_empty_title') }}</h4>
                <p class="text-muted-brand small mb-0">{{ __('ui.dashboard_home.chart_empty_desc') }}</p>
            </div>
        @else
            <div id="incomeExpensesChart" style="min-height: 320px;"></div>
        @endif
    </div>

    {{-- Latest Bookings & Low-Stock Items --}}
    <div class="row g-4">
        {{-- Latest Bookings --}}
        <div class="col-lg-7">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <h3 class="h5 fw-bold mb-0">{{ __('ui.dashboard_home.latest_bookings') }}</h3>
                    <a href="{{ route('home-visits.index') }}" class="btn btn-sm btn-lab-outline">
                        {{ __('ui.dashboard_home.view_all') }}
                    </a>
                </div>

                <div id="latestBookingsContainer">
                @if ($latestBookings->isEmpty())
                    <div class="text-center py-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-brand-blue mb-3" style="width: 52px; height: 52px;">
                            <i class="fa-solid fa-house-medical"></i>
                        </div>
                        <h4 class="h6 fw-bold mb-1">{{ __('ui.dashboard_home.no_bookings_title') }}</h4>
                        <p class="text-muted-brand small mb-0">{{ __('ui.dashboard_home.no_bookings_desc') }}</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('ui.components.tables.patient') }}</th>
                                    <th>{{ __('ui.components.tables.date') }}</th>
                                    <th>{{ __('ui.components.tables.status') }}</th>
                                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestBookings as $booking)
                                    @php
                                        $statusValue = $booking->status?->value ?? 'pending';
                                        $badgeClass = match ($statusValue) {
                                            'confirmed' => 'badge-lab-blue',
                                            'completed' => 'badge-lab-green',
                                            'cancelled' => 'bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill small fw-semibold',
                                            default => 'badge-lab-neutral',
                                        };
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $booking->customer?->name ?? '—' }}</div>
                                            <small class="text-muted-brand">{{ $booking->customer?->phone ?? '' }}</small>
                                        </td>
                                        <td class="small">
                                            {{ $booking->scheduled_at?->format('Y-m-d H:i') ?? '—' }}
                                        </td>
                                        <td>
                                            <span class="{{ $badgeClass }}">
                                                {{ __('ui.components.statuses.' . $statusValue) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('home-visits.show', $booking) }}" class="btn btn-sm btn-lab-outline">
                                                {{ __('ui.components.tables.view') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                </div>
            </div>
        </div>

        {{-- Low-Stock Items --}}
        <div class="col-lg-5">
            <div class="lab-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <h3 class="h5 fw-bold mb-0">{{ __('ui.dashboard_home.low_stock_items') }}</h3>
                    <a href="{{ route('inventory-items.index') }}" class="btn btn-sm btn-lab-outline">
                        {{ __('ui.dashboard_home.view_all') }}
                    </a>
                </div>

                <div id="lowStockItemsContainer">
                @if ($lowStockItems->isEmpty())
                    <div class="text-center py-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-brand-green mb-3" style="width: 52px; height: 52px;">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <h4 class="h6 fw-bold mb-1">{{ __('ui.dashboard_home.no_low_stock_title') }}</h4>
                        <p class="text-muted-brand small mb-0">{{ __('ui.dashboard_home.no_low_stock_desc') }}</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($lowStockItems as $item)
                            <div class="list-group-item bg-transparent px-0 py-3 d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    <div class="fw-semibold">{{ $item->name }}</div>
                                    <small class="text-muted-brand">
                                        {{ __('ui.dashboard_home.stock_level', [
                                            'qty' => number_format((float) $item->quantity, 2),
                                            'min' => number_format((float) $item->min_quantity, 2),
                                            'unit' => $item->unit,
                                        ]) }}
                                    </small>
                                </div>
                                <a href="{{ route('inventory-items.show', $item) }}" class="btn btn-sm btn-lab-outline flex-shrink-0">
                                    {{ __('ui.components.tables.view') }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
@else
    {{-- Non-Owner Module Shortcuts --}}
    @php
        $modules = [
            ['permission' => 'customers.view', 'route' => 'customers.index', 'icon' => 'fa-hospital-user', 'color' => 'text-brand-blue', 'label' => __('ui.sidebar.customers')],
            ['permission' => 'services.view', 'route' => 'services.index', 'icon' => 'fa-vial-circle-check', 'color' => 'text-brand-green', 'label' => __('ui.sidebar.services')],
            ['permission' => 'home-visits.view', 'route' => 'home-visits.index', 'icon' => 'fa-house-medical', 'color' => 'text-brand-blue', 'label' => __('ui.sidebar.home_visits')],
            ['permission' => 'inventory.view', 'route' => 'inventory-items.index', 'icon' => 'fa-boxes-stacked', 'color' => 'text-brand-green', 'label' => __('ui.sidebar.inventory_items')],
            ['permission' => 'inventory.view', 'route' => 'stock-movements.index', 'icon' => 'fa-arrows-rotate', 'color' => 'text-brand-blue', 'label' => __('ui.sidebar.stock_movements')],
            ['permission' => 'campaigns.view', 'route' => 'campaigns.index', 'icon' => 'fa-bullhorn', 'color' => 'text-brand-green', 'label' => __('ui.sidebar.campaigns')],
            ['permission' => 'suppliers.view', 'route' => 'suppliers.index', 'icon' => 'fa-truck-medical', 'color' => 'text-brand-green', 'label' => __('ui.sidebar.suppliers')],
            ['permission' => 'supplier-purchases.view', 'route' => 'supplier-purchases.index', 'icon' => 'fa-file-invoice-dollar', 'color' => 'text-brand-blue', 'label' => __('ui.sidebar.supplier_purchases')],
            ['permission' => 'transactions.view', 'route' => 'transactions.index', 'icon' => 'fa-coins', 'color' => 'text-brand-green', 'label' => __('ui.sidebar.transactions')],
        ];
    @endphp

    <div class="row g-3">
        @foreach ($modules as $mod)
            @can($mod['permission'])
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="lab-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="btn-icon-surface {{ $mod['color'] }} flex-shrink-0">
                                <i class="fa-solid {{ $mod['icon'] }}"></i>
                            </span>
                            <h3 class="h6 fw-bold mb-0">{{ $mod['label'] }}</h3>
                        </div>
                        <a href="{{ route($mod['route']) }}" class="btn btn-sm btn-lab-outline w-100">
                            {{ __('ui.dashboard_home.open_module') }}
                        </a>
                    </div>
                </div>
            @endcan
        @endforeach
    </div>
@endrole
@endsection

@role('owner')
    @push('scripts')
        @if (! empty($ownerStats['cash_flow_chart']['has_data']))
            <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}" defer></script>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var chart = null;
                var el = document.getElementById('incomeExpensesChart');
                var currency = @json(__('ui.public.currency'));

                @if (! empty($ownerStats['cash_flow_chart']['has_data']))
                    if (el && typeof ApexCharts !== 'undefined') {
                        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                        var chartData = @json($ownerStats['cash_flow_chart']);

                        var options = {
                            chart: {
                                type: 'bar',
                                height: 320,
                                fontFamily: 'Cairo, sans-serif',
                                toolbar: { show: false },
                                background: 'transparent'
                            },
                            theme: {
                                mode: isDark ? 'dark' : 'light'
                            },
                            series: [
                                {
                                    name: @json(__('ui.dashboard_home.income_series')),
                                    data: chartData.income
                                },
                                {
                                    name: @json(__('ui.dashboard_home.expenses_series')),
                                    data: chartData.expenses
                                }
                            ],
                            colors: ['#00A651', '#DC3545'],
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    columnWidth: '48%',
                                    borderRadius: 6
                                }
                            },
                            dataLabels: { enabled: false },
                            stroke: {
                                show: true,
                                width: 2,
                                colors: ['transparent']
                            },
                            xaxis: {
                                categories: chartData.labels
                            },
                            yaxis: {
                                labels: {
                                    formatter: function (val) {
                                        return Number(val).toLocaleString();
                                    }
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function (val) {
                                        return Number(val).toLocaleString() + ' ' + currency;
                                    }
                                }
                            },
                            legend: {
                                position: 'top'
                            },
                            grid: {
                                borderColor: isDark ? '#2d3748' : '#e2e8f0'
                            }
                        };

                        chart = new ApexCharts(el, options);
                        chart.render();

                        var observer = new MutationObserver(function () {
                            var darkNow = document.documentElement.getAttribute('data-theme') === 'dark';
                            chart.updateOptions({
                                theme: { mode: darkNow ? 'dark' : 'light' },
                                grid: { borderColor: darkNow ? '#2d3748' : '#e2e8f0' }
                            });
                        });
                        observer.observe(document.documentElement, {
                            attributes: true,
                            attributeFilter: ['data-theme']
                        });
                    }
                @endif

                function escapeText(value) {
                    var div = document.createElement('div');
                    div.textContent = value == null ? '' : String(value);
                    return div.innerHTML;
                }

                function formatMoney(val) {
                    return Number(val || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                function badgeClassFor(status) {
                    if (status === 'confirmed') return 'badge-lab-blue';
                    if (status === 'completed') return 'badge-lab-green';
                    if (status === 'cancelled') return 'bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill small fw-semibold';
                    return 'badge-lab-neutral';
                }

                function refreshOwnerDashboard() {
                    fetch(@json(route('dashboard.owner-overview')), {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(function (res) {
                        if (!res.ok) throw new Error('Failed');
                        return res.json();
                    })
                    .then(function (data) {
                        var todayEl = document.getElementById('statTodayBookings');
                        var incEl = document.getElementById('statMonthIncome');
                        var expEl = document.getElementById('statMonthExpenses');
                        var netEl = document.getElementById('statNetProfit');
                        var lowEl = document.getElementById('statLowStock');
                        var msgEl = document.getElementById('statUnreadMessages');

                        if (todayEl) todayEl.textContent = Number(data.today_bookings_count || 0).toLocaleString();
                        if (incEl) incEl.innerHTML = formatMoney(data.month_income) + ' <small class="fs-6 fw-normal">' + escapeText(currency) + '</small>';
                        if (expEl) expEl.innerHTML = formatMoney(data.month_expenses) + ' <small class="fs-6 fw-normal">' + escapeText(currency) + '</small>';
                        if (netEl) {
                            netEl.innerHTML = formatMoney(data.month_net_profit) + ' <small class="fs-6 fw-normal">' + escapeText(currency) + '</small>';
                            netEl.className = 'h3 fw-bold mb-1 ' + ((data.month_net_profit || 0) >= 0 ? 'text-brand-blue' : 'text-danger');
                        }
                        if (lowEl) lowEl.textContent = Number(data.low_stock_count || 0).toLocaleString();
                        if (msgEl) msgEl.textContent = Number(data.unread_messages_count || 0).toLocaleString();

                        if (chart && data.cash_flow_chart) {
                            chart.updateSeries([
                                { name: @json(__('ui.dashboard_home.income_series')), data: data.cash_flow_chart.income || [] },
                                { name: @json(__('ui.dashboard_home.expenses_series')), data: data.cash_flow_chart.expenses || [] }
                            ]);
                        }

                        var bookingsContainer = document.getElementById('latestBookingsContainer');
                        if (bookingsContainer && Array.isArray(data.latest_bookings) && data.latest_bookings.length > 0) {
                            var rowsHtml = data.latest_bookings.map(function (b) {
                                return '<tr>' +
                                    '<td><div class="fw-semibold">' + escapeText(b.customer_name) + '</div><small class="text-muted-brand">' + escapeText(b.customer_phone) + '</small></td>' +
                                    '<td class="small">' + escapeText(b.scheduled_at) + '</td>' +
                                    '<td><span class="' + badgeClassFor(b.status_value) + '">' + escapeText(b.status_label) + '</span></td>' +
                                    '<td class="text-end"><a href="' + escapeText(b.show_url) + '" class="btn btn-sm btn-lab-outline">' + escapeText(@json(__('ui.components.tables.view'))) + '</a></td>' +
                                    '</tr>';
                            }).join('');
                            bookingsContainer.innerHTML =
                                '<div class="table-responsive"><table class="table align-middle mb-0"><thead><tr>' +
                                '<th>' + escapeText(@json(__('ui.components.tables.patient'))) + '</th>' +
                                '<th>' + escapeText(@json(__('ui.components.tables.date'))) + '</th>' +
                                '<th>' + escapeText(@json(__('ui.components.tables.status'))) + '</th>' +
                                '<th class="text-end">' + escapeText(@json(__('ui.components.tables.actions'))) + '</th>' +
                                '</tr></thead><tbody>' + rowsHtml + '</tbody></table></div>';
                        }

                        var lowContainer = document.getElementById('lowStockItemsContainer');
                        if (lowContainer && Array.isArray(data.low_stock_items) && data.low_stock_items.length > 0) {
                            var itemsHtml = data.low_stock_items.map(function (item) {
                                return '<div class="list-group-item bg-transparent px-0 py-3 d-flex align-items-center justify-content-between gap-2">' +
                                    '<div><div class="fw-semibold">' + escapeText(item.name) + '</div>' +
                                    '<small class="text-muted-brand">' + escapeText(item.stock_level_text) + '</small></div>' +
                                    '<a href="' + escapeText(item.show_url) + '" class="btn btn-sm btn-lab-outline flex-shrink-0">' + escapeText(@json(__('ui.components.tables.view'))) + '</a>' +
                                    '</div>';
                            }).join('');
                            lowContainer.innerHTML = '<div class="list-group list-group-flush">' + itemsHtml + '</div>';
                        }
                    })
                    .catch(function () {
                        // Silent fail; next pulse retries
                    });
                }

                if (window.DarElTahalelPulse) {
                    window.DarElTahalelPulse.register('owner_overview', refreshOwnerDashboard);
                }
            });
        </script>
    @endpush
@endrole
