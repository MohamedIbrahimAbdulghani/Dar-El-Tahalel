@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
    $switchLocale = $isRtl ? 'en' : 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.sidebar.dashboard')) — {{ __('ui.brand.name') }}</title>

    <script>
        (function () {
            var theme = localStorage.getItem('dar_el_tahalel_theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <link href="{{ asset('vendor/cairo/cairo.css') }}" rel="stylesheet">

    @if ($isRtl)
        <link href="{{ asset('vendor/bootstrap/css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    @endif

    <link href="{{ asset('vendor/fontawesome/css/all.min.css') }}" rel="stylesheet">
    @if (session('success') || session('error'))
        <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    @endif
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <div class="dashboard-wrapper">
        <aside id="dashboardSidebar" class="dashboard-sidebar">
            <div class="lab-dome-bar rounded-0"></div>
            <div class="p-3 border-bottom d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo.jpg') }}" alt="{{ __('ui.brand.name') }}" width="38" height="38" class="rounded-3 bg-white p-1 border">
                <div class="lh-sm">
                    <div class="fw-bold">{{ __('ui.brand.name') }}</div>
                    <small class="text-muted-brand" style="font-size: 0.72rem;">{{ __('ui.brand.english_name') }}</small>
                </div>
            </div>

            <div class="flex-grow-1 overflow-auto py-2">
                <div class="sidebar-section-label">{{ __('ui.sidebar.overview') }}</div>
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line fa-fw"></i>
                    <span>{{ __('ui.sidebar.dashboard') }}</span>
                </a>

                @canany(['customers.view', 'services.view', 'home-visits.view', 'inventory.view', 'campaigns.view', 'contact-messages.view'])
                    <div class="sidebar-section-label">{{ __('ui.sidebar.operations') }}</div>
                    @can('customers.view')
                        <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-hospital-user fa-fw"></i>
                            <span>{{ __('ui.sidebar.customers') }}</span>
                        </a>
                    @endcan
                    @can('services.view')
                        <a href="{{ route('services.index') }}" class="sidebar-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-vial-circle-check fa-fw"></i>
                            <span>{{ __('ui.sidebar.services') }}</span>
                        </a>
                    @endcan
                    @can('home-visits.view')
                        <a href="{{ route('home-visits.index') }}" class="sidebar-link {{ request()->routeIs('home-visits.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-house-medical fa-fw"></i>
                            <span>{{ __('ui.sidebar.home_visits') }}</span>
                        </a>
                    @endcan
                    @can('inventory.view')
                        <a href="{{ route('inventory-items.index') }}" class="sidebar-link {{ request()->routeIs('inventory-items.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-boxes-stacked fa-fw"></i>
                            <span>{{ __('ui.sidebar.inventory_items') }}</span>
                        </a>
                        <a href="{{ route('stock-movements.index') }}" class="sidebar-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-arrows-rotate fa-fw"></i>
                            <span>{{ __('ui.sidebar.stock_movements') }}</span>
                        </a>
                    @endcan
                    @can('campaigns.view')
                        <a href="{{ route('campaigns.index') }}" class="sidebar-link {{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-bullhorn fa-fw"></i>
                            <span>{{ __('ui.sidebar.campaigns') }}</span>
                        </a>
                    @endcan
                    @can('contact-messages.view')
                        <a href="{{ route('contact-messages.index') }}" class="sidebar-link {{ request()->routeIs('contact-messages.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-envelope-open-text fa-fw"></i>
                            <span>{{ __('ui.sidebar.contact_messages') }}</span>
                        </a>
                    @endcan
                @endcanany

                @canany(['suppliers.view', 'supplier-purchases.view', 'transactions.view'])
                    <div class="sidebar-section-label">{{ __('ui.sidebar.finance') }}</div>
                    @can('suppliers.view')
                        <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-truck-medical fa-fw"></i>
                            <span>{{ __('ui.sidebar.suppliers') }}</span>
                        </a>
                    @endcan
                    @can('supplier-purchases.view')
                        <a href="{{ route('supplier-purchases.index') }}" class="sidebar-link {{ request()->routeIs('supplier-purchases.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-invoice-dollar fa-fw"></i>
                            <span>{{ __('ui.sidebar.supplier_purchases') }}</span>
                        </a>
                    @endcan
                    @can('transactions.view')
                        <a href="{{ route('transactions.index') }}" class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-coins fa-fw"></i>
                            <span>{{ __('ui.sidebar.transactions') }}</span>
                        </a>
                    @endcan
                @endcanany

                @canany(['users.view', 'settings.view'])
                    <div class="sidebar-section-label">{{ __('ui.sidebar.administration') }}</div>
                    @can('users.view')
                        <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-users-gear fa-fw"></i>
                            <span>{{ __('ui.sidebar.users') }}</span>
                        </a>
                    @endcan
                    @can('settings.view')
                        <a href="{{ route('settings.index') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-sliders fa-fw"></i>
                            <span>{{ __('ui.sidebar.settings') }}</span>
                        </a>
                    @endcan
                @endcanany
            </div>
        </aside>

        <div class="dashboard-main">
            <header class="dashboard-topbar px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-icon-surface d-lg-none" data-sidebar-toggle aria-label="{{ __('ui.nav.menu') }}">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-bold">@yield('page_title', __('ui.sidebar.dashboard'))</h1>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-icon-surface" data-theme-toggle title="{{ __('ui.nav.toggle_theme') }}" aria-label="{{ __('ui.nav.toggle_theme') }}">
                        <i class="fa-solid fa-moon" data-theme-icon></i>
                    </button>

                    <a href="{{ route('lang.switch', $switchLocale) }}" class="btn btn-sm btn-lab-outline">
                        <i class="fa-solid fa-globe me-1"></i>
                        {{ __('ui.nav.language_switch') }}
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-sm btn-icon-surface w-auto px-2 gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user-doctor text-brand-blue"></i>
                                <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="px-3 py-1">
                                    <small class="text-muted-brand">{{ auth()->user()->email }}</small>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-1"></i>
                                            {{ __('ui.nav.logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </header>

            <main class="dashboard-content p-3 p-lg-4 flex-grow-1">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/theme.js') }}" defer></script>

    @if (session('success') || session('error'))
        <script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
        <script src="{{ asset('vendor/toastr/toastr.min.js') }}" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof toastr !== 'undefined') {
                    @if (session('success'))
                        toastr.success(@json(session('success')));
                    @endif
                    @if (session('error'))
                        toastr.error(@json(session('error')));
                    @endif
                }
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
