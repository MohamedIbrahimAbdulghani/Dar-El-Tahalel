@extends('layouts.public')

@section('title', __('ui.public.contact_page_title'))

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
    <div class="mb-4" data-aos="fade-up">
        <h1 class="h2 fw-bold mb-1">{{ __('ui.public.contact_page_title') }}</h1>
        <p class="text-muted-brand mb-0">{{ __('ui.public.contact_page_subtitle') }}</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5" data-aos="fade-up">
            <div class="lab-card lab-card-dome h-100">
                <div class="lab-dome-bar"></div>
                <div class="p-4 d-flex flex-column gap-3">
                    <div>
                        <small class="text-muted-brand d-block">{{ __('ui.public.lab_phone') }}</small>
                        <div class="fw-bold fs-5"><i class="fa-solid fa-phone text-brand-green me-2"></i>{{ $settings['phone'] ?? '' }}</div>
                    </div>
                    <div>
                        <small class="text-muted-brand d-block">{{ __('ui.public.lab_address') }}</small>
                        <div class="fw-semibold"><i class="fa-solid fa-location-dot text-brand-blue me-2"></i>{{ $labAddress }}</div>
                    </div>
                    @if (! empty($settings['working_hours']))
                        <div>
                            <small class="text-muted-brand d-block">{{ __('ui.public.lab_hours') }}</small>
                            <div class="fw-semibold"><i class="fa-regular fa-clock text-brand-blue me-2"></i>{{ $settings['working_hours'] }}</div>
                        </div>
                    @endif
                    @if (! empty($settings['facebook_url']))
                        <div>
                            <small class="text-muted-brand d-block">{{ __('ui.public.lab_facebook') }}</small>
                            <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-lab-outline btn-sm mt-1">
                                <i class="fa-brands fa-facebook me-1"></i>
                                {{ __('ui.public.visit_facebook') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
            <div class="lab-card p-4 h-100">
                <form method="POST" action="{{ route('contact-messages.store') }}" class="row g-3" id="contactPageForm">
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
                        <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-lab-primary" id="contactSubmitBtn">
                            <i class="fa-solid fa-paper-plane me-1"></i>
                            {{ __('ui.public.contact_submit') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('contactPageForm');
        var btn = document.getElementById('contactSubmitBtn');
        if (form && btn) {
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + @json(__('ui.public.contact_submitting'));
            });
        }
    });
</script>
@endpush
