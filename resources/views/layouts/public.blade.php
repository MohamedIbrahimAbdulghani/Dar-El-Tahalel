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
    <title>@yield('title', __('ui.brand.name')) — {{ __('ui.brand.english_name') }}</title>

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
<body class="d-flex flex-column min-vh-100">
    <div class="lab-dome-bar rounded-0"></div>

    <nav class="navbar navbar-expand-lg public-navbar sticky-top">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="{{ __('ui.brand.name') }}" width="42" height="42" class="rounded-3 object-fit-contain bg-white p-1 border">
                <div class="d-flex flex-column lh-sm">
                    <span class="fw-bold fs-6">{{ __('ui.brand.name') }}</span>
                    <small class="text-muted-brand" style="font-size: 0.72rem;">{{ __('ui.brand.tagline') }}</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbarNav" aria-label="{{ __('ui.nav.menu') }}">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.services') ? 'active' : '' }}" href="{{ route('public.services') }}">{{ __('ui.nav.services') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}" href="{{ route('public.about') }}">{{ __('ui.nav.about') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.home-visit') ? 'active' : '' }}" href="{{ route('public.home-visit') }}">{{ __('ui.nav.home_visit') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">{{ __('ui.nav.contact') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('components') ? 'active' : '' }}" href="{{ route('components') }}">{{ __('ui.nav.components') }}</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-icon-surface" data-theme-toggle title="{{ __('ui.nav.toggle_theme') }}" aria-label="{{ __('ui.nav.toggle_theme') }}">
                        <i class="fa-solid fa-moon" data-theme-icon></i>
                    </button>

                    <a href="{{ route('lang.switch', $switchLocale) }}" class="btn btn-sm btn-lab-outline">
                        <i class="fa-solid fa-globe me-1"></i>
                        {{ __('ui.nav.language_switch') }}
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-lab-primary">
                            <i class="fa-solid fa-gauge-high me-1"></i>
                            {{ __('ui.nav.dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-lab-primary">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>
                            {{ __('ui.nav.login') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @inject('footerSettingsRepo', 'App\Repositories\SettingRepository')
    @php
        $footerSettings = $footerSettingsRepo->getAllAsMap();
        $footerAddress = $isRtl
            ? ($footerSettings['address_ar'] ?? '')
            : ($footerSettings['address_en'] ?? '');
    @endphp
    <footer class="public-footer py-5 mt-5">
        <div class="container">
            <div class="row gy-4 align-items-start">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('images/logo.jpg') }}" alt="{{ __('ui.brand.name') }}" width="48" height="48" class="rounded-3 bg-white p-1 border">
                        <div>
                            <div class="fw-bold fs-5">{{ __('ui.brand.name') }} — {{ __('ui.brand.english_name') }}</div>
                            <small class="text-muted-brand">{{ __('ui.brand.tagline') }}</small>
                        </div>
                    </div>
                    <p class="text-muted-brand small mb-0">{{ __('ui.brand.copyright') }}</p>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h3 class="h6 fw-bold mb-3">{{ __('ui.footer.quick_links') }}</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-muted-brand">{{ __('ui.nav.home') }}</a></li>
                        <li><a href="{{ route('public.services') }}" class="text-decoration-none text-muted-brand">{{ __('ui.nav.services') }}</a></li>
                        <li><a href="{{ route('public.about') }}" class="text-decoration-none text-muted-brand">{{ __('ui.nav.about') }}</a></li>
                        <li><a href="{{ route('public.home-visit') }}" class="text-decoration-none text-muted-brand">{{ __('ui.nav.home_visit') }}</a></li>
                        <li><a href="{{ route('public.contact') }}" class="text-decoration-none text-muted-brand">{{ __('ui.nav.contact') }}</a></li>
                    </ul>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <h3 class="h6 fw-bold mb-3">{{ __('ui.footer.contact_info') }}</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-muted-brand mb-0">
                        @if (! empty($footerSettings['phone']))
                            <li><i class="fa-solid fa-phone text-brand-green me-2"></i>{{ $footerSettings['phone'] }}</li>
                        @endif
                        @if (! empty($footerAddress))
                            <li><i class="fa-solid fa-location-dot text-brand-blue me-2"></i>{{ $footerAddress }}</li>
                        @endif
                        @if (! empty($footerSettings['working_hours']))
                            <li>
                                <i class="fa-regular fa-clock text-brand-blue me-2"></i>
                                {{ $footerSettings['working_hours'] }}
                            </li>
                        @endif
                        @if (! empty($footerSettings['facebook_url']))
                            <li>
                                <a href="{{ $footerSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-brand-blue fw-semibold">
                                    <i class="fa-brands fa-facebook me-2"></i>{{ __('ui.public.visit_facebook') }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </footer>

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
