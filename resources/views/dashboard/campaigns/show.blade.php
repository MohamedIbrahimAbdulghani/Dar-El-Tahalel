@extends('layouts.dashboard')

@section('title', __('ui.campaigns.details_title'))
@section('page_title', __('ui.campaigns.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $campaign->title }}</h2>
            <span class="badge-lab-blue">{{ __('ui.campaigns.statuses.' . ($campaign->status?->value ?? 'draft')) }}</span>
        </div>
        <div class="d-flex gap-2">
            @can('campaigns.edit')
                <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square me-1"></i>{{ __('ui.crud.edit') }}</a>
            @endcan
            <a href="{{ route('campaigns.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
        </div>
    </div>
</div>
<div class="lab-card p-4">
    <div class="row g-3">
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.campaigns.audience_type') }}</div><div class="fw-semibold">{{ $campaign->audience_type }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.campaigns.recipients') }}</div><div class="fw-semibold">{{ $campaign->recipients_count }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.campaigns.sent_failed') }}</div><div class="fw-semibold"><span class="text-brand-green">{{ $campaign->sent_count }}</span> / <span class="text-danger">{{ $campaign->failed_count }}</span></div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.campaigns.message') }}</div><div>{{ $campaign->message }}</div></div>
    </div>
</div>
@endsection
