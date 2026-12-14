@extends('layouts.dashboard')

@section('title', __('ui.settings.details_title'))
@section('page_title', __('ui.settings.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0" dir="ltr">{{ $setting->key }}</h2>
        <div class="d-flex gap-2">
            @can('settings.edit')
                <a href="{{ route('settings.edit', $setting) }}" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square me-1"></i>{{ __('ui.crud.edit') }}</a>
            @endcan
            <a href="{{ route('settings.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
        </div>
    </div>
</div>
<div class="lab-card p-4">
    <div class="small text-muted-brand mb-1">{{ __('ui.settings.value') }}</div>
    <div class="fw-semibold">{{ $setting->value ?: '—' }}</div>
</div>
@endsection
