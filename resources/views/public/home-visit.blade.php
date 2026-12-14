@extends('layouts.public')

@section('title', __('ui.public.booking_page_title'))

@push('styles')
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('vendor/aos/aos.js') }}" defer></script>
@endpush

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9" data-aos="fade-up">
            <div class="mb-4">
                <h1 class="h2 fw-bold mb-1">{{ __('ui.public.booking_page_title') }}</h1>
                <p class="text-muted-brand mb-0">{{ __('ui.public.booking_page_subtitle') }}</p>
            </div>

            <div class="lab-card lab-card-dome">
                <div class="lab-dome-bar"></div>
                <div class="p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.home-visit.store') }}" class="row g-3" id="homeVisitBookingForm">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_phone') }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_date') }}</label>
                            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" class="form-control @error('scheduled_at') is-invalid @enderror" required>
                            @error('scheduled_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_address') }}</label>
                            <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_services') }}</label>
                            @if ($services->isEmpty())
                                <div class="alert alert-warning mb-0">{{ __('ui.public.no_services_found') }}</div>
                            @else
                                <div class="row g-2">
                                    @foreach ($services as $service)
                                        <div class="col-md-6">
                                            <label class="lab-card p-3 d-flex align-items-center justify-content-between gap-2 cursor-pointer">
                                                <div class="d-flex align-items-center gap-2">
                                                    <input
                                                        class="form-check-input js-service-checkbox"
                                                        type="checkbox"
                                                        name="service_ids[]"
                                                        value="{{ $service->id }}"
                                                        data-price="{{ (float) $service->price }}"
                                                        {{ in_array($service->id, old('service_ids', []), true) ? 'checked' : '' }}
                                                    >
                                                    <span class="fw-semibold">{{ $isRtl ? $service->name_ar : $service->name_en }}</span>
                                                </div>
                                                <span class="badge-lab-green">
                                                    {{ number_format((float) $service->price, 2) }} {{ __('ui.public.currency') }}
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @error('service_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('ui.public.booking_notes') }}</label>
                            <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top">
                            <div>
                                <small class="text-muted-brand d-block">{{ __('ui.public.booking_total') }}</small>
                                <span id="bookingTotalAmount" class="h4 fw-bold text-brand-blue mb-0">0.00</span>
                                <span class="fw-semibold text-brand-blue">{{ __('ui.public.currency') }}</span>
                            </div>

                            <button type="submit" class="btn btn-lab-secondary btn-lg" id="bookingSubmitBtn">
                                <i class="fa-solid fa-house-medical me-1"></i>
                                {{ __('ui.public.booking_submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var checkboxes = document.querySelectorAll('.js-service-checkbox');
        var totalEl = document.getElementById('bookingTotalAmount');
        var form = document.getElementById('homeVisitBookingForm');
        var submitBtn = document.getElementById('bookingSubmitBtn');

        function updateTotal() {
            var total = 0;
            checkboxes.forEach(function (cb) {
                if (cb.checked) {
                    total += parseFloat(cb.getAttribute('data-price') || '0');
                }
            });
            if (totalEl) {
                totalEl.textContent = total.toFixed(2);
            }
        }

        checkboxes.forEach(function (cb) {
            cb.addEventListener('change', updateTotal);
        });
        updateTotal();

        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + @json(__('ui.public.booking_submitting'));
            });
        }
    });
</script>
@endpush
