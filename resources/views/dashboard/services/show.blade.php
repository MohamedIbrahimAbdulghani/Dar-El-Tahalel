@extends('layouts.dashboard')

@section('title', __('ui.services.details_title'))
@section('page_title', __('ui.services.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $isRtl ? $service->name_ar : $service->name_en }}</h2>
            <span class="badge-lab-neutral">{{ $service->category }}</span>
            <span class="badge-lab-green ms-1">{{ number_format((float) $service->price, 2) }} {{ __('ui.public.currency') }}</span>
        </div>
        <div class="d-flex gap-2">
            @can('services.edit')
                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square me-1"></i>{{ __('ui.crud.edit') }}</a>
            @endcan
            <a href="{{ route('services.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
        </div>
    </div>
</div>
<div class="lab-card p-4">
    <div class="row g-3">
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.services.name_ar') }}</div><div class="fw-semibold">{{ $service->name_ar }}</div></div>
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.services.name_en') }}</div><div class="fw-semibold" dir="ltr">{{ $service->name_en }}</div></div>
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.services.code') }}</div><div class="fw-semibold" dir="ltr">{{ $service->code ?: '—' }}</div></div>
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.services.status') }}</div><div>{!! $service->is_active ? '<span class="badge-lab-green">' . __('ui.users.active') . '</span>' : '<span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">' . __('ui.users.inactive') . '</span>' !!}</div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.services.description') }}</div><div>{{ $service->description ?: '—' }}</div></div>
    </div>
</div>
@endsection
