@extends('layouts.dashboard')

@section('title', __('ui.services.edit_title'))
@section('page_title', __('ui.services.edit_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.services.edit_title') }} — {{ $isRtl ? $service->name_ar : $service->name_en }}</h2>
        <a href="{{ route('services.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4"><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<div class="lab-card p-4">
    <form method="POST" action="{{ route('services.update', $service) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name_ar" class="form-label fw-semibold">{{ __('ui.services.name_ar') }} <span class="text-danger">*</span></label>
                <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $service->name_ar) }}" class="form-control @error('name_ar') is-invalid @enderror" required>
                @error('name_ar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="name_en" class="form-label fw-semibold">{{ __('ui.services.name_en') }} <span class="text-danger">*</span></label>
                <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $service->name_en) }}" dir="ltr" class="form-control @error('name_en') is-invalid @enderror" required>
                @error('name_en') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="category" class="form-label fw-semibold">{{ __('ui.services.category') }} <span class="text-danger">*</span></label>
                <input type="text" id="category" name="category" value="{{ old('category', $service->category) }}" class="form-control @error('category') is-invalid @enderror" required>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="code" class="form-label fw-semibold">{{ __('ui.services.code') }}</label>
                <input type="text" id="code" name="code" value="{{ old('code', $service->code) }}" dir="ltr" class="form-control @error('code') is-invalid @enderror">
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="price" class="form-label fw-semibold">{{ __('ui.services.price') }} <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $service->price) }}" class="form-control @error('price') is-invalid @enderror" required>
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">{{ __('ui.services.description') }}</label>
                <textarea id="description" name="description" rows="2" class="form-control">{{ old('description', $service->description) }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $service->is_active))>
                    <label class="form-check-label fw-semibold" for="is_active">{{ __('ui.users.is_active') }}</label>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save_changes') }}</button>
            <a href="{{ route('services.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
