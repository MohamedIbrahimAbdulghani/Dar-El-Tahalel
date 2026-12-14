@extends('layouts.public')

@section('title', __('ui.public.about_page_title'))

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

<div class="container py-5">
    <div class="row align-items-center gy-4 mb-5">
        <div class="col-lg-7" data-aos="fade-up">
            <span class="badge-lab-blue mb-2 d-inline-block">{{ __('ui.brand.tagline') }}</span>
            <h1 class="display-6 fw-bold mb-3">{{ __('ui.public.about_page_title') }}</h1>
            <p class="lead text-muted-brand mb-4">{{ __('ui.public.about_page_subtitle') }}</p>

            <div class="lab-card lab-card-dome mb-4">
                <div class="lab-dome-bar"></div>
                <div class="p-4">
                    <h2 class="h5 fw-bold mb-2">{{ __('ui.public.about_story_title') }}</h2>
                    <p class="text-muted-brand mb-3">{{ __('ui.public.about_story_body') }}</p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><i class="fa-solid fa-circle-check text-brand-green me-2"></i>{{ __('ui.public.about_values_1') }}</li>
                        <li><i class="fa-solid fa-circle-check text-brand-green me-2"></i>{{ __('ui.public.about_values_2') }}</li>
                        <li><i class="fa-solid fa-circle-check text-brand-green me-2"></i>{{ __('ui.public.about_values_3') }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-5 text-center" data-aos="zoom-in">
            <div class="hero-emblem-stage mb-4">
                <div class="hero-orbit-ring"></div>
                <div class="hero-orbit-swoosh"></div>
                <div class="hero-logo-core">
                    <img src="{{ asset('images/logo.jpg') }}" alt="{{ __('ui.brand.name') }}" class="img-fluid rounded-3">
                </div>
            </div>

            <div class="lab-card p-4 text-start">
                <div class="mb-2"><i class="fa-solid fa-phone text-brand-green me-2"></i><strong>{{ __('ui.public.lab_phone') }}:</strong> {{ $settings['phone'] ?? '' }}</div>
                <div class="mb-2"><i class="fa-solid fa-location-dot text-brand-blue me-2"></i><strong>{{ __('ui.public.lab_address') }}:</strong> {{ $labAddress }}</div>
                @if (! empty($settings['working_hours']))
                    <div><i class="fa-regular fa-clock text-brand-blue me-2"></i><strong>{{ __('ui.public.lab_hours') }}:</strong> {{ $settings['working_hours'] }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
