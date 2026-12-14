@extends('layouts.public')

@section('title', __('ui.nav.home'))

@push('styles')
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('vendor/aos/aos.js') }}" defer></script>
@endpush

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $labAddress = $isRtl
        ? ($settings['address_ar'] ?? '')
        : ($settings['address_en'] ?? '');
@endphp

{{-- Hero Section --}}
<section class="public-hero-section py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="badge-lab-green d-inline-flex align-items-center gap-2 mb-3">
                    <i class="fa-solid fa-microscope"></i>
                    <span>{{ __('ui.public.hero_badge') }}</span>
                </span>

                <h1 class="display-5 fw-bold lh-base mb-3">
                    {{ __('ui.public.hero_title') }}
                </h1>

                <p class="lead text-muted-brand mb-4">
                    {{ __('ui.public.hero_subtitle') }}
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ route('public.home-visit') }}" class="btn btn-lab-secondary btn-lg">
                        <i class="fa-solid fa-house-medical me-2"></i>
                        {{ __('ui.public.cta_book') }}
                    </a>
                    <a href="{{ route('public.services') }}" class="btn btn-lab-outline btn-lg">
                        <i class="fa-solid fa-vial-circle-check me-2"></i>
                        {{ __('ui.public.cta_services') }}
                    </a>
                </div>

                <div class="row g-3 pt-2">
                    <div class="col-sm-4">
                        <div class="lab-card p-3 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-brand-blue fs-5"></i>
                            <span class="small fw-bold">{{ __('ui.public.stats_accuracy') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="lab-card p-3 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-truck-medical text-brand-green fs-5"></i>
                            <span class="small fw-bold">{{ __('ui.public.stats_home_draw') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="lab-card p-3 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clock text-brand-blue fs-5"></i>
                            <span class="small fw-bold">{{ __('ui.public.stats_fast_results') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center" data-aos="zoom-in" data-aos-delay="120">
                <div class="hero-emblem-stage">
                    <div class="hero-orbit-ring"></div>
                    <div class="hero-orbit-swoosh"></div>
                    <span class="hero-bubble hero-bubble-blue"></span>
                    <span class="hero-bubble hero-bubble-green"></span>
                    <div class="hero-logo-core">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Dar El-Tahalel" class="img-fluid rounded-3">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="public-section-alt py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="h2 fw-bold mb-2">{{ __('ui.public.why_title') }}</h2>
            <div class="lab-section-divider mb-3"></div>
            <p class="text-muted-brand mb-0">{{ __('ui.public.why_subtitle') }}</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
                <div class="lab-card lab-card-dome h-100">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4">
                        <div class="btn-icon-surface text-brand-blue mb-3">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ __('ui.public.feature_1_title') }}</h3>
                        <p class="text-muted-brand small mb-0">{{ __('ui.public.feature_1_desc') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
                <div class="lab-card lab-card-dome h-100">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4">
                        <div class="btn-icon-surface text-brand-green mb-3">
                            <i class="fa-solid fa-house-medical"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ __('ui.public.feature_2_title') }}</h3>
                        <p class="text-muted-brand small mb-0">{{ __('ui.public.feature_2_desc') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="190">
                <div class="lab-card lab-card-dome h-100">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4">
                        <div class="btn-icon-surface text-brand-blue mb-3">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ __('ui.public.feature_3_title') }}</h3>
                        <p class="text-muted-brand small mb-0">{{ __('ui.public.feature_3_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Services --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
            <div>
                <h2 class="h2 fw-bold mb-1">{{ __('ui.public.featured_services_title') }}</h2>
                <p class="text-muted-brand mb-0">{{ __('ui.public.featured_services_subtitle') }}</p>
            </div>
            <a href="{{ route('public.services') }}" class="btn btn-lab-outline">
                {{ __('ui.public.view_all_services') }}
            </a>
        </div>

        @if ($services->isEmpty())
            <div class="lab-card p-5 text-center" data-aos="fade-up">
                <i class="fa-solid fa-vials fs-2 text-muted-brand mb-2"></i>
                <p class="text-muted-brand mb-0">{{ __('ui.public.no_services_found') }}</p>
            </div>
        @else
            <div class="row g-3">
                @foreach ($services->take(6) as $service)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="lab-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge-lab-blue">{{ $service->category }}</span>
                                    @if ($service->code)
                                        <small class="text-muted-brand fw-semibold">{{ $service->code }}</small>
                                    @endif
                                </div>
                                <h3 class="h6 fw-bold mb-1">
                                    {{ $isRtl ? $service->name_ar : $service->name_en }}
                                </h3>
                                <small class="text-muted-brand d-block mb-3">
                                    {{ $isRtl ? $service->name_en : $service->name_ar }}
                                </small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold text-brand-green fs-5">
                                    {{ number_format((float) $service->price, 2) }} {{ __('ui.public.currency') }}
                                </span>
                                <a href="{{ route('public.home-visit') }}" class="btn btn-sm btn-lab-primary">
                                    {{ __('ui.components.cards.book_now') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Quick Contact & Lab Info --}}
<section class="public-section-alt py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5" data-aos="fade-up">
                <div class="lab-card lab-card-dome h-100">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4">
                        <h2 class="h4 fw-bold mb-3">{{ __('ui.footer.contact_info') }}</h2>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            <li class="d-flex align-items-start gap-3">
                                <span class="btn-icon-surface text-brand-green flex-shrink-0"><i class="fa-solid fa-phone"></i></span>
                                <div>
                                    <small class="text-muted-brand d-block">{{ __('ui.public.lab_phone') }}</small>
                                    <span class="fw-bold">{{ $settings['phone'] ?? '' }}</span>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <span class="btn-icon-surface text-brand-blue flex-shrink-0"><i class="fa-solid fa-location-dot"></i></span>
                                <div>
                                    <small class="text-muted-brand d-block">{{ __('ui.public.lab_address') }}</small>
                                    <span class="fw-semibold">{{ $labAddress }}</span>
                                </div>
                            </li>
                            @if (! empty($settings['working_hours']))
                                <li class="d-flex align-items-start gap-3">
                                    <span class="btn-icon-surface text-brand-blue flex-shrink-0"><i class="fa-regular fa-clock"></i></span>
                                    <div>
                                        <small class="text-muted-brand d-block">{{ __('ui.public.lab_hours') }}</small>
                                        <span class="fw-semibold">{{ $settings['working_hours'] }}</span>
                                    </div>
                                </li>
                            @endif
                            @if (! empty($settings['facebook_url']))
                                <li class="d-flex align-items-start gap-3">
                                    <span class="btn-icon-surface text-brand-blue flex-shrink-0"><i class="fa-brands fa-facebook-f"></i></span>
                                    <div>
                                        <small class="text-muted-brand d-block">{{ __('ui.public.lab_facebook') }}</small>
                                        <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="fw-bold text-brand-blue text-decoration-none">
                                            {{ __('ui.public.visit_facebook') }}
                                        </a>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                <div class="lab-card p-4 h-100">
                    <h2 class="h4 fw-bold mb-3">{{ __('ui.public.contact_page_title') }}</h2>
                    <form method="POST" action="{{ route('contact-messages.store') }}" class="row g-3 js-loading-form">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('ui.public.contact_name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('ui.public.contact_phone') }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('ui.public.contact_email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('ui.public.contact_message') }}</label>
                            <textarea name="message" rows="3" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-lab-primary" data-loading-text="{{ __('ui.public.contact_submitting') }}">
                                <i class="fa-solid fa-paper-plane me-1"></i>
                                {{ __('ui.public.contact_submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
