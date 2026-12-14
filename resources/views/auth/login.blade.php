@extends('layouts.auth')

@section('title', __('ui.auth.title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $switchLocale = $isRtl ? 'en' : 'ar';
@endphp

<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">
        {{-- Branded Panel (compact top banner on mobile, split panel on desktop) --}}
        <div class="col-lg-5 auth-brand-panel d-flex flex-column justify-content-between p-4 p-lg-5">
            {{-- Inline SVG Molecule / Dots Pattern --}}
            <svg class="auth-brand-pattern" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" aria-hidden="true">
                <defs>
                    <pattern id="authMoleculeGrid" width="64" height="64" patternUnits="userSpaceOnUse">
                        <circle cx="12" cy="12" r="2.2" fill="#FFFFFF" />
                        <circle cx="48" cy="24" r="1.6" fill="#64B437" />
                        <circle cx="28" cy="50" r="2" fill="#FFFFFF" />
                        <line x1="12" y1="12" x2="48" y2="24" stroke="#FFFFFF" stroke-width="0.6" stroke-opacity="0.45" />
                        <line x1="48" y1="24" x2="28" y2="50" stroke="#FFFFFF" stroke-width="0.6" stroke-opacity="0.35" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#authMoleculeGrid)" />
            </svg>

            {{-- Inline SVG Orbit Swoosh (slow transform/opacity motion, disabled under prefers-reduced-motion) --}}
            <svg class="auth-brand-orbit d-none d-lg-block" viewBox="0 0 500 500" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="250" cy="250" r="190" fill="none" stroke="#FFFFFF" stroke-width="1.2" stroke-dasharray="8 8" stroke-opacity="0.45" />
                <path d="M 80 260 A 170 170 0 0 1 420 240" fill="none" stroke="#64B437" stroke-width="3" stroke-linecap="round" stroke-opacity="0.7" />
                <path d="M 420 260 A 170 170 0 0 1 80 240" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-opacity="0.5" />
                <circle cx="250" cy="60" r="6" fill="#64B437" />
                <circle cx="250" cy="440" r="5" fill="#FFFFFF" />
            </svg>

            <div class="position-relative z-1 d-flex align-items-center justify-content-between d-lg-block">
                <div class="d-flex align-items-center gap-3">
                    <div class="auth-logo-badge flex-shrink-0">
                        <img src="{{ asset('images/logo.jpg') }}" alt="{{ __('ui.brand.name') }}" class="img-fluid rounded-3">
                    </div>
                    <div>
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 mb-1 d-none d-lg-inline-block">
                            {{ __('ui.auth.panel_badge') }}
                        </span>
                        <h1 class="h4 h3-lg fw-bold text-white mb-0">{{ __('ui.brand.name') }}</h1>
                        <div class="small text-white-50">{{ __('ui.brand.english_name') }}</div>
                    </div>
                </div>
            </div>

            <div class="position-relative z-1 d-none d-lg-block my-auto py-4">
                <p class="lead text-white mb-3">{{ __('ui.brand.tagline') }}</p>
                <p class="text-white-50 mb-0">{{ __('ui.auth.panel_subtitle') }}</p>
            </div>

            <div class="position-relative z-1 d-none d-lg-block small text-white-50">
                {{ __('ui.brand.copyright') }}
            </div>
        </div>

        {{-- Form Side --}}
        <div class="col-lg-7 d-flex flex-column justify-content-between p-4 p-lg-5">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <a href="{{ route('home') }}" class="btn btn-sm btn-lab-outline">
                    <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
                    {{ __('ui.auth.back_home') }}
                </a>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-icon-surface" data-theme-toggle title="{{ __('ui.nav.toggle_theme') }}" aria-label="{{ __('ui.nav.toggle_theme') }}">
                        <i class="fa-solid fa-moon" data-theme-icon></i>
                    </button>
                    <a href="{{ route('lang.switch', $switchLocale) }}" class="btn btn-sm btn-lab-outline">
                        <i class="fa-solid fa-globe me-1"></i>
                        {{ __('ui.nav.language_switch') }}
                    </a>
                </div>
            </div>

            <div class="my-auto mx-auto w-100 py-4" style="max-width: 440px;">
                <div class="lab-card lab-card-dome">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4 p-sm-5">
                        <div class="mb-4">
                            <h2 class="h4 fw-bold mb-1">{{ __('ui.auth.title') }}</h2>
                            <p class="text-muted-brand small mb-0">{{ __('ui.auth.subtitle') }}</p>
                        </div>

                        @if (session('lockout_seconds'))
                            <div class="alert alert-warning py-2 px-3 small d-flex align-items-center gap-2" role="alert" id="lockoutAlert" data-seconds="{{ (int) session('lockout_seconds') }}">
                                <i class="fa-solid fa-clock flex-shrink-0"></i>
                                <span id="lockoutMessage">{{ __('ui.auth.lockout_wait', ['seconds' => (int) session('lockout_seconds')]) }}</span>
                            </div>
                        @elseif ($errors->any())
                            <div class="alert alert-danger py-2 px-3 small" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.attempt') }}" class="d-flex flex-column gap-3" id="loginForm" novalidate>
                            @csrf

                            <div>
                                <label for="email" class="form-label fw-semibold">{{ __('ui.auth.email') }}</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="{{ __('ui.auth.email_placeholder') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >
                                <div class="invalid-feedback" id="emailFeedback">
                                    @error('email'){{ $message }}@enderror
                                </div>
                            </div>

                            <div>
                                <label for="password" class="form-label fw-semibold">{{ __('ui.auth.password') }}</label>
                                <div class="input-group">
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary"
                                        id="togglePasswordBtn"
                                        aria-label="{{ __('ui.auth.show_password') }}"
                                        title="{{ __('ui.auth.show_password') }}"
                                    >
                                        <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                                    </button>
                                    <div class="invalid-feedback" id="passwordFeedback">
                                        @error('password'){{ $message }}@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">
                                    {{ __('ui.auth.remember') }}
                                </label>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-lab-primary w-100 py-2 mt-1"
                                id="loginSubmitBtn"
                                {{ session('lockout_seconds') ? 'disabled' : '' }}
                            >
                                <i class="fa-solid fa-right-to-bracket me-2"></i>
                                {{ __('ui.auth.submit') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="text-center text-muted-brand small d-lg-none">
                {{ __('ui.brand.copyright') }}
            </div>
            <div class="d-none d-lg-block"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('loginForm');
        var emailInput = document.getElementById('email');
        var passwordInput = document.getElementById('password');
        var emailFeedback = document.getElementById('emailFeedback');
        var passwordFeedback = document.getElementById('passwordFeedback');
        var submitBtn = document.getElementById('loginSubmitBtn');
        var toggleBtn = document.getElementById('togglePasswordBtn');
        var toggleIcon = document.getElementById('togglePasswordIcon');
        var lockoutAlert = document.getElementById('lockoutAlert');
        var lockoutMessage = document.getElementById('lockoutMessage');

        var messages = {
            emailRequired: @json(__('ui.auth.email_required')),
            emailInvalid: @json(__('ui.auth.email_invalid')),
            passwordRequired: @json(__('ui.auth.password_required')),
            submitting: @json(__('ui.auth.submitting')),
            showPassword: @json(__('ui.auth.show_password')),
            hidePassword: @json(__('ui.auth.hide_password')),
            lockoutWait: @json(__('ui.auth.lockout_wait', ['seconds' => '__SECONDS__']))
        };

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                var isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleIcon.className = isHidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
                var label = isHidden ? messages.hidePassword : messages.showPassword;
                toggleBtn.setAttribute('aria-label', label);
                toggleBtn.setAttribute('title', label);
            });
        }

        if (lockoutAlert && lockoutMessage && submitBtn) {
            var remaining = parseInt(lockoutAlert.getAttribute('data-seconds') || '0', 10);
            if (remaining > 0) {
                var timer = setInterval(function () {
                    remaining -= 1;
                    if (remaining <= 0) {
                        clearInterval(timer);
                        lockoutAlert.remove();
                        submitBtn.disabled = false;
                    } else {
                        lockoutMessage.textContent = messages.lockoutWait.replace('__SECONDS__', String(remaining));
                    }
                }, 1000);
            }
        }

        if (form && emailInput && passwordInput && submitBtn) {
            form.addEventListener('submit', function (event) {
                var valid = true;
                var emailVal = emailInput.value.trim();

                if (!emailVal) {
                    emailInput.classList.add('is-invalid');
                    emailFeedback.textContent = messages.emailRequired;
                    valid = false;
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                    emailInput.classList.add('is-invalid');
                    emailFeedback.textContent = messages.emailInvalid;
                    valid = false;
                } else {
                    emailInput.classList.remove('is-invalid');
                }

                if (!passwordInput.value) {
                    passwordInput.classList.add('is-invalid');
                    passwordFeedback.textContent = messages.passwordRequired;
                    valid = false;
                } else {
                    passwordInput.classList.remove('is-invalid');
                }

                if (!valid) {
                    event.preventDefault();
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + messages.submitting;
            });
        }
    });
</script>
@endpush
