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
    @if (session('success') || session('error') || session('warning'))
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
                        @php
                            $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
                            $badgeLabel = $unreadNotificationsCount > 9 ? '9+' : (string) $unreadNotificationsCount;
                        @endphp
                        <div class="dropdown" id="notificationsDropdownWrapper">
                            <button
                                class="btn-icon-surface position-relative"
                                type="button"
                                id="notificationsBellBtn"
                                data-bs-toggle="dropdown"
                                data-bs-auto-close="outside"
                                aria-expanded="false"
                                title="{{ __('ui.notifications.center_title') }}"
                                aria-label="{{ __('ui.notifications.center_title') }}"
                            >
                                <i class="fa-regular fa-bell"></i>
                                <span
                                    id="notificationsBadge"
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $unreadNotificationsCount === 0 ? 'd-none' : '' }}"
                                    style="font-size: 0.65rem;"
                                >{{ $badgeLabel }}</span>
                            </button>

                            <div class="dropdown-menu dropdown-menu-end p-0 shadow-lg border-0 overflow-hidden" aria-labelledby="notificationsBellBtn" style="width: min(360px, 92vw);">
                                <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between gap-2">
                                    <span class="fw-bold small">{{ __('ui.notifications.center_title') }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" id="bellSoundToggleBtn" class="btn btn-link btn-sm p-0 text-decoration-none small" title="{{ __('ui.notifications.sound_on') }}">
                                            <i id="bellSoundIcon" class="fa-solid fa-volume-high text-brand-blue"></i>
                                            <span id="bellSoundLabel" class="visually-hidden">{{ __('ui.notifications.sound_on') }}</span>
                                        </button>
                                        <button type="button" id="bellMarkAllReadBtn" class="btn btn-link btn-sm p-0 text-decoration-none small {{ $unreadNotificationsCount === 0 ? 'd-none' : '' }}">
                                            {{ __('ui.notifications.mark_all_read') }}
                                        </button>
                                    </div>
                                </div>

                                <div id="bellNotificationsBody" class="overflow-auto" style="max-height: 340px;">
                                    <div class="text-center py-4 small text-muted-brand">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                        {{ __('ui.notifications.loading') }}
                                    </div>
                                </div>

                                <div class="px-3 py-2 border-top text-center">
                                    <a href="{{ route('notifications.index') }}" class="small fw-semibold text-decoration-none">
                                        {{ __('ui.notifications.view_all') }}
                                    </a>
                                </div>
                            </div>
                        </div>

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

    @if (session('success') || session('error') || session('warning'))
        <script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
        <script src="{{ asset('vendor/toastr/toastr.min.js') }}" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof toastr !== 'undefined') {
                    @if (session('success'))
                        toastr.success(@json(session('success')));
                    @endif
                    @if (session('warning'))
                        toastr.warning(@json(session('warning')));
                    @endif
                    @if (session('error'))
                        toastr.error(@json(session('error')));
                    @endif
                }
            });
        </script>
    @endif

    @auth
        <div
            id="liveToastContainer"
            class="toast-container position-fixed top-0 end-0 p-3"
            style="z-index: 1090; max-width: min(360px, 92vw);"
        ></div>
        <div
            id="livePulseConfig"
            class="d-none"
            data-pulse-url="{{ route('dashboard.pulse') }}"
            data-notifications-url="{{ route('notifications.index') }}"
            data-grouped-title="{{ __('ui.notifications.grouped_toast_title') }}"
            data-grouped-body="{{ __('ui.notifications.grouped_toast_body') }}"
            data-sound-on="{{ __('ui.notifications.sound_on') }}"
            data-sound-muted="{{ __('ui.notifications.sound_muted') }}"
            data-initial-cursor="{{ auth()->user()->notifications()->latest()->value('created_at')?->toIso8601String() ?? now()->toIso8601String() }}"
        ></div>
        <script src="{{ asset('js/live-pulse.js') }}" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var feedUrl = @json(route('notifications.feed'));
                var markAllUrl = @json(route('notifications.mark-all-read'));
                var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                var badgeEl = document.getElementById('notificationsBadge');
                var bodyEl = document.getElementById('bellNotificationsBody');
                var markAllBtn = document.getElementById('bellMarkAllReadBtn');
                var bellBtn = document.getElementById('notificationsBellBtn');
                var dropdownWrapper = document.getElementById('notificationsDropdownWrapper');
                var emptyText = @json(__('ui.notifications.empty_title'));
                var errorText = @json(__('ui.notifications.load_error'));

                function escapeText(value) {
                    var div = document.createElement('div');
                    div.textContent = value == null ? '' : String(value);
                    return div.innerHTML;
                }

                function updateBadge(count, badgeText) {
                    if (!badgeEl) {
                        return;
                    }
                    if (count > 0) {
                        badgeEl.textContent = badgeText;
                        badgeEl.classList.remove('d-none');
                        if (markAllBtn) {
                            markAllBtn.classList.remove('d-none');
                        }
                    } else {
                        badgeEl.textContent = '0';
                        badgeEl.classList.add('d-none');
                        if (markAllBtn) {
                            markAllBtn.classList.add('d-none');
                        }
                    }
                }

                function renderItems(items) {
                    if (!bodyEl) {
                        return;
                    }
                    if (!Array.isArray(items) || items.length === 0) {
                        bodyEl.innerHTML = '<div class="text-center py-4 px-3 small text-muted-brand"><i class="fa-regular fa-bell-slash d-block mb-2 fs-5"></i>' + escapeText(emptyText) + '</div>';
                        return;
                    }

                    var html = '<div class="list-group list-group-flush">';
                    items.forEach(function (item) {
                        var unreadClass = item.is_read ? '' : 'bg-primary bg-opacity-10';
                        var dotHtml = item.is_read ? '' : '<span class="rounded-circle bg-primary flex-shrink-0" style="width: 8px; height: 8px; margin-top: 6px;"></span>';
                        html += '<a href="' + escapeText(item.show_url) + '" class="list-group-item list-group-item-action px-3 py-2 border-bottom ' + unreadClass + '">';
                        html += '<div class="d-flex align-items-start gap-2">';
                        html += '<span class="mt-1 ' + escapeText(item.color_class) + ' flex-shrink-0"><i class="fa-solid ' + escapeText(item.icon) + '"></i></span>';
                        html += '<div class="flex-grow-1 min-w-0">';
                        html += '<div class="d-flex align-items-center justify-content-between gap-2">';
                        html += '<span class="fw-semibold small text-truncate">' + escapeText(item.title) + '</span>';
                        html += dotHtml;
                        html += '</div>';
                        html += '<div class="small text-muted-brand text-truncate">' + escapeText(item.message) + '</div>';
                        html += '<div class="text-muted-brand" style="font-size: 0.72rem;">' + escapeText(item.relative_time) + '</div>';
                        html += '</div></div></a>';
                    });
                    html += '</div>';
                    bodyEl.innerHTML = html;
                }

                function fetchFeed(renderList) {
                    fetch(feedUrl, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Failed');
                        }
                        return response.json();
                    })
                    .then(function (data) {
                        updateBadge(data.unread_count || 0, data.badge_text || '0');
                        if (renderList) {
                            renderItems(data.items || []);
                        }
                    })
                    .catch(function () {
                        if (renderList && bodyEl) {
                            bodyEl.innerHTML = '<div class="text-center py-4 px-3 small text-danger">' + escapeText(errorText) + '</div>';
                        }
                    });
                }

                if (bellBtn) {
                    bellBtn.addEventListener('show.bs.dropdown', function () {
                        fetchFeed(true);
                    });
                }

                if (markAllBtn) {
                    markAllBtn.addEventListener('click', function () {
                        markAllBtn.disabled = true;
                        fetch(markAllUrl, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        })
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error('Failed');
                            }
                            return response.json();
                        })
                        .then(function () {
                            fetchFeed(true);
                        })
                        .finally(function () {
                            markAllBtn.disabled = false;
                        });
                    });
                }

                if (window.DarElTahalelPulse) {
                    window.DarElTahalelPulse.register('notifications', function (payload) {
                        if (payload && typeof payload.unread_count !== 'undefined') {
                            updateBadge(payload.unread_count, payload.badge_text || '0');
                        }
                        var isOpen = dropdownWrapper && dropdownWrapper.querySelector('.dropdown-menu.show');
                        fetchFeed(Boolean(isOpen));
                    });
                }
            });
        </script>
    @endauth

    @stack('scripts')
</body>
</html>
