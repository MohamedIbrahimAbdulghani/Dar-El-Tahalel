@extends('layouts.dashboard')

@section('title', __('ui.home_visits.details_title'))
@section('page_title', __('ui.home_visits.details_title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $statusValue = $homeVisit->status?->value ?? 'pending';
    $badgeClass = match ($statusValue) {
        'pending' => 'badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-semibold',
        'confirmed' => 'badge-lab-blue',
        'completed' => 'badge-lab-green',
        'cancelled' => 'badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-semibold',
        default => 'badge-lab-neutral',
    };
    $currency = __('ui.public.currency');
@endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="h5 fw-bold mb-0">{{ $homeVisit->customer?->name ?? '—' }}</h2>
                <span class="{{ $badgeClass }}">{{ __('ui.components.statuses.' . $statusValue) }}</span>
            </div>
            <p class="text-muted-brand small mb-0">
                <i class="fa-solid fa-calendar-clock me-1"></i>
                <span dir="ltr">{{ $homeVisit->scheduled_at?->format('Y-m-d H:i') ?? '—' }}</span>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('home-visits.edit')
                <a href="{{ route('home-visits.edit', $homeVisit) }}" class="btn btn-sm btn-lab-secondary">
                    <i class="fa-solid fa-pen-to-square me-1"></i>
                    {{ __('ui.crud.edit') }}
                </a>
            @endcan
            <a href="{{ route('home-visits.index') }}" class="btn btn-sm btn-lab-outline">
                <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
                {{ __('ui.crud.back_to_list') }}
            </a>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Customer & Booking Info --}}
        <div class="lab-card p-4 mb-4">
            <h3 class="h6 fw-bold mb-3">{{ __('ui.home_visits.booking_info') }}</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="small text-muted-brand">{{ __('ui.home_visits.customer') }}</div>
                    <div class="fw-semibold">{{ $homeVisit->customer?->name ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted-brand">{{ __('ui.home_visits.phone') }}</div>
                    <div class="fw-semibold" dir="ltr">{{ $homeVisit->customer?->phone ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted-brand">{{ __('ui.home_visits.staff') }}</div>
                    <div class="fw-semibold">{{ $homeVisit->staff?->name ?? __('ui.home_visits.unassigned') }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted-brand">{{ __('ui.home_visits.scheduled_at') }}</div>
                    <div class="fw-semibold" dir="ltr">{{ $homeVisit->scheduled_at?->format('Y-m-d H:i') ?? '—' }}</div>
                </div>
                <div class="col-12">
                    <div class="small text-muted-brand">{{ __('ui.home_visits.address') }}</div>
                    <div class="fw-semibold">{{ $homeVisit->address }}</div>
                </div>
                <div class="col-12">
                    <div class="small text-muted-brand">{{ __('ui.home_visits.notes') }}</div>
                    <div>{{ $homeVisit->notes ?: __('ui.home_visits.no_notes') }}</div>
                </div>
            </div>
        </div>

        {{-- Requested Tests --}}
        <div class="lab-card p-4">
            <h3 class="h6 fw-bold mb-3">{{ __('ui.home_visits.requested_tests') }}</h3>
            @if ($homeVisit->services->isEmpty())
                <div class="text-center py-4 text-muted-brand small">
                    {{ __('ui.home_visits.no_tests') }}
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('ui.home_visits.test_name') }}</th>
                                <th>{{ __('ui.home_visits.test_code') }}</th>
                                <th class="text-end">{{ __('ui.home_visits.test_price') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($homeVisit->services as $service)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $isRtl ? $service->name_ar : $service->name_en }}
                                    </td>
                                    <td class="small text-muted-brand">{{ $service->code ?? '—' }}</td>
                                    <td class="text-end fw-semibold">
                                        {{ number_format((float) $service->pivot->price, 2) }} {{ $currency }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-end">{{ __('ui.home_visits.total_price') }}</th>
                                <th class="text-end text-brand-green fs-5">
                                    {{ number_format($totalPrice, 2) }} {{ $currency }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Quick Actions --}}
    @can('home-visits.edit')
        <div class="col-lg-4">
            <div class="lab-card p-4 mb-4">
                <h3 class="h6 fw-bold mb-3">{{ __('ui.home_visits.change_status') }}</h3>
                <form method="POST" action="{{ route('home-visits.update-status', $homeVisit) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="quickStatus" class="form-label small fw-semibold">{{ __('ui.home_visits.status') }}</label>
                        <select id="quickStatus" name="status" class="form-select">
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" @selected($statusValue === $status->value)>
                                    {{ __('ui.components.statuses.' . $status->value) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-lab-primary btn-sm w-100">
                        <i class="fa-solid fa-check me-1"></i>
                        {{ __('ui.home_visits.update_status_button') }}
                    </button>
                </form>
            </div>

            <div class="lab-card p-4">
                <h3 class="h6 fw-bold mb-3">{{ __('ui.home_visits.assign_staff') }}</h3>
                <form method="POST" action="{{ route('home-visits.assign-staff', $homeVisit) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="quickStaff" class="form-label small fw-semibold">{{ __('ui.home_visits.staff') }}</label>
                        <select id="quickStaff" name="staff_id" class="form-select">
                            <option value="">{{ __('ui.home_visits.unassigned') }}</option>
                            @foreach ($staff as $member)
                                <option value="{{ $member->id }}" @selected($homeVisit->staff_id === $member->id)>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-lab-secondary btn-sm w-100">
                        <i class="fa-solid fa-user-check me-1"></i>
                        {{ __('ui.home_visits.assign_staff_button') }}
                    </button>
                </form>
            </div>
        </div>
    @endcan
</div>
@endsection
