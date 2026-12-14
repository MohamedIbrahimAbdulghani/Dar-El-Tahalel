@extends('layouts.dashboard')

@section('title', __('ui.settings.edit_title'))
@section('page_title', __('ui.settings.edit_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.settings.edit_title') }} — <span dir="ltr">{{ $setting->key }}</span></h2>
        <a href="{{ route('settings.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
<div class="lab-card p-4">
    <form method="POST" action="{{ route('settings.update', $setting) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label for="key" class="form-label fw-semibold">{{ __('ui.settings.key') }} <span class="text-danger">*</span></label><input type="text" id="key" name="key" value="{{ old('key', $setting->key) }}" dir="ltr" class="form-control @error('key') is-invalid @enderror" required>@error('key')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="value" class="form-label fw-semibold">{{ __('ui.settings.value') }}</label><input type="text" id="value" name="value" value="{{ old('value', $setting->value) }}" class="form-control"></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save_changes') }}</button><a href="{{ route('settings.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a></div>
    </form>
</div>
@endsection
