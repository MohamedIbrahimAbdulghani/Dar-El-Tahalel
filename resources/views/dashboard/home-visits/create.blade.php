@extends('layouts.dashboard')

@section('title', __('ui.home_visits.create_title'))
@section('page_title', __('ui.home_visits.create_title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $currency = __('ui.public.currency');
@endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.home_visits.create_title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.home_visits.create_subtitle') }}</p>
        </div>
        <a href="{{ route('home-visits.index') }}" class="btn btn-sm btn-lab-outline">
            <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
            {{ __('ui.crud.back_to_list') }}
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4">
        <div class="fw-bold mb-1">{{ __('ui.home_visits.validation_summary') }}</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="lab-card p-4">
    <form method="POST" action="{{ route('home-visits.store') }}" id="bookingForm">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="customer_id" class="form-label fw-semibold">{{ __('ui.home_visits.customer') }} <span class="text-danger">*</span></label>
                <select id="customer_id" name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                    <option value="">{{ __('ui.home_visits.select_customer') }}</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') === $customer->id)>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
                @error('customer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="staff_id" class="form-label fw-semibold">{{ __('ui.home_visits.staff') }}</label>
                <select id="staff_id" name="staff_id" class="form-select @error('staff_id') is-invalid @enderror">
                    <option value="">{{ __('ui.home_visits.unassigned') }}</option>
                    @foreach ($staff as $member)
                        <option value="{{ $member->id }}" @selected(old('staff_id') === $member->id)>
                            {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                @error('staff_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="scheduled_at" class="form-label fw-semibold">{{ __('ui.home_visits.scheduled_at') }} <span class="text-danger">*</span></label>
                <input type="datetime-local" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}" class="form-control @error('scheduled_at') is-invalid @enderror" required>
                @error('scheduled_at')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="status" class="form-label fw-semibold">{{ __('ui.home_visits.status') }} <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', 'pending') === $status->value)>
                            {{ __('ui.components.statuses.' . $status->value) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="address" class="form-label fw-semibold">{{ __('ui.home_visits.address') }} <span class="text-danger">*</span></label>
                <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">{{ __('ui.home_visits.requested_tests') }} <span class="text-danger">*</span></label>
                @error('service_ids')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror
                <div class="row g-2">
                    @forelse ($services as $service)
                        <div class="col-sm-6 col-lg-4">
                            <label class="d-flex align-items-center justify-content-between gap-2 p-3 border rounded-3 h-100 cursor-pointer">
                                <span class="d-flex align-items-center gap-2">
                                    <input
                                        type="checkbox"
                                        name="service_ids[]"
                                        value="{{ $service->id }}"
                                        class="form-check-input mt-0 js-service-checkbox"
                                        data-price="{{ (float) $service->price }}"
                                        @checked(in_array($service->id, old('service_ids', []), true))
                                    >
                                    <span class="small fw-semibold">{{ $isRtl ? $service->name_ar : $service->name_en }}</span>
                                </span>
                                <span class="badge-lab-blue small flex-shrink-0">{{ number_format((float) $service->price, 2) }} {{ $currency }}</span>
                            </label>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-muted-brand small">{{ __('ui.home_visits.no_active_services') }}</div>
                        </div>
                    @endforelse
                </div>
                <div class="mt-3 fw-bold">
                    {{ __('ui.home_visits.total_price') }}:
                    <span id="liveTotalPrice" class="text-brand-green">0.00</span> {{ $currency }}
                </div>
            </div>

            <div class="col-12">
                <label for="notes" class="form-label fw-semibold">{{ __('ui.home_visits.notes') }}</label>
                <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary" id="saveBookingBtn">
                <i class="fa-solid fa-floppy-disk me-1"></i>
                {{ __('ui.home_visits.save_button') }}
            </button>
            <a href="{{ route('home-visits.index') }}" class="btn btn-lab-outline">{{ __('ui.home_visits.cancel') }}</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var checkboxes = document.querySelectorAll('.js-service-checkbox');
        var totalEl = document.getElementById('liveTotalPrice');
        var form = document.getElementById('bookingForm');
        var saveBtn = document.getElementById('saveBookingBtn');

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

        if (form && saveBtn) {
            form.addEventListener('submit', function () {
                saveBtn.disabled = true;
            });
        }
    });
</script>
@endpush
