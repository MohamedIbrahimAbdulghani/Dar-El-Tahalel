@extends('layouts.dashboard')

@section('title', __('ui.campaigns.edit_title'))
@section('page_title', __('ui.campaigns.edit_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.campaigns.edit_title') }} — {{ $campaign->title }}</h2>
        <a href="{{ route('campaigns.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
<div class="lab-card p-4">
    <form method="POST" action="{{ route('campaigns.update', $campaign) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label for="title" class="form-label fw-semibold">{{ __('ui.campaigns.campaign_title') }} <span class="text-danger">*</span></label><input type="text" id="title" name="title" value="{{ old('title', $campaign->title) }}" class="form-control" required></div>
            <div class="col-md-3"><label for="audience_type" class="form-label fw-semibold">{{ __('ui.campaigns.audience_type') }} <span class="text-danger">*</span></label><select id="audience_type" name="audience_type" class="form-select" required>@foreach (['all_customers', 'recent_visitors', 'home_visit_customers'] as $aud)<option value="{{ $aud }}" @selected(old('audience_type', $campaign->audience_type) === $aud)>{{ $aud }}</option>@endforeach</select></div>
            <div class="col-md-3"><label for="status" class="form-label fw-semibold">{{ __('ui.home_visits.status') }} <span class="text-danger">*</span></label><select id="status" name="status" class="form-select" required>@foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(old('status', $campaign->status?->value) === $s->value)>{{ __('ui.campaigns.statuses.' . $s->value) }}</option>@endforeach</select></div>
            <div class="col-12"><label for="message" class="form-label fw-semibold">{{ __('ui.campaigns.message') }} <span class="text-danger">*</span></label><textarea id="message" name="message" rows="4" class="form-control" required>{{ old('message', $campaign->message) }}</textarea></div>
            <div class="col-md-4"><label for="recipients_count" class="form-label fw-semibold">{{ __('ui.campaigns.recipients') }}</label><input type="number" min="0" id="recipients_count" name="recipients_count" value="{{ old('recipients_count', $campaign->recipients_count) }}" class="form-control"></div>
            <div class="col-md-4"><label for="sent_count" class="form-label fw-semibold">{{ __('ui.campaigns.sent_count') }}</label><input type="number" min="0" id="sent_count" name="sent_count" value="{{ old('sent_count', $campaign->sent_count) }}" class="form-control"></div>
            <div class="col-md-4"><label for="failed_count" class="form-label fw-semibold">{{ __('ui.campaigns.failed_count') }}</label><input type="number" min="0" id="failed_count" name="failed_count" value="{{ old('failed_count', $campaign->failed_count) }}" class="form-control"></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save_changes') }}</button><a href="{{ route('campaigns.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a></div>
    </form>
</div>
@endsection
