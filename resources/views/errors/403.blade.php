@php
    $locale = app()->getLocale();
    $isRtl = $locale === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — {{ __('ui.errors.403_title') }} | {{ __('ui.brand.name') }}</title>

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
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center p-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="lab-card lab-card-dome text-center overflow-hidden">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4 p-md-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger mb-3" style="width: 72px; height: 72px;">
                            <i class="fa-solid fa-shield-halved fa-2x"></i>
                        </div>
                        <div class="display-5 fw-bold text-brand-blue mb-2">403</div>
                        <h1 class="h4 fw-bold mb-2">{{ __('ui.errors.403_title') }}</h1>
                        <p class="text-muted-brand mb-4">{{ __('ui.errors.403_message') }}</p>
                        <a href="{{ route('dashboard') }}" class="btn btn-lab-primary px-4">
                            <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
                            {{ __('ui.errors.back_to_dashboard') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/theme.js') }}" defer></script>
</body>
</html>
