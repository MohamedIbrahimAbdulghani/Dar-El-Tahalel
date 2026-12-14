@extends('layouts.dashboard')

@section('title', __('ui.customers.details_title'))
@section('page_title', __('ui.customers.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $customer->name }}</h2>
            <p class="text-muted-brand small mb-0" dir="ltr">{{ $customer->phone }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('customers.edit')
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-lab-secondary">
                    <i class="fa-solid fa-pen-to-square me-1"></i>{{ __('ui.crud.edit') }}
                </a>
            @endcan
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-lab-outline">
                <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}
            </a>
        </div>
    </div>
</div>

<div class="lab-card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.customers.email') }}</div><div class="fw-semibold" dir="ltr">{{ $customer->email ?: '—' }}</div></div>
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.customers.address') }}</div><div class="fw-semibold">{{ $customer->address ?: '—' }}</div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.customers.notes') }}</div><div>{{ $customer->notes ?: '—' }}</div></div>
    </div>
</div>

<div class="lab-card p-4">
    <h3 class="h6 fw-bold mb-3">{{ __('ui.customers.recent_visits') }}</h3>
    @if ($customer->homeVisits->isEmpty())
        <div class="text-muted-brand small">{{ __('ui.customers.no_visits') }}</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('ui.home_visits.scheduled_at') }}</th>
                        <th>{{ __('ui.home_visits.address') }}</th>
                        <th>{{ __('ui.home_visits.status') }}</th>
                        <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customer->homeVisits as $visit)
                        <tr>
                            <td class="small" dir="ltr">{{ $visit->scheduled_at?->format('Y-m-d H:i') ?? '—' }}</td>
                            <td class="small">{{ $visit->address }}</td>
                            <td><span class="badge-lab-blue">{{ __('ui.components.statuses.' . ($visit->status?->value ?? 'pending')) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('home-visits.show', $visit) }}" class="btn btn-sm btn-lab-outline">{{ __('ui.components.tables.view') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
