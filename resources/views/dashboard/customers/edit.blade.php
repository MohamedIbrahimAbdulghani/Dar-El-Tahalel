@extends('layouts.dashboard')

@section('title', __('ui.customers.edit_title'))
@section('page_title', __('ui.customers.edit_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.customers.edit_title') }} — {{ $customer->name }}</h2>
        <a href="{{ route('customers.index') }}" class="btn btn-sm btn-lab-outline">
            <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
            {{ __('ui.crud.back_to_list') }}
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4">
        <ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
    </div>
@endif

<div class="lab-card p-4">
    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">{{ __('ui.customers.name') }} <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold">{{ __('ui.customers.phone') }} <span class="text-danger">*</span></label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" dir="ltr" class="form-control @error('phone') is-invalid @enderror" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">{{ __('ui.customers.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}" dir="ltr" class="form-control @error('email') is-invalid @enderror">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="address" class="form-label fw-semibold">{{ __('ui.customers.address') }}</label>
                <input type="text" id="address" name="address" value="{{ old('address', $customer->address) }}" class="form-control @error('address') is-invalid @enderror">
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="notes" class="form-label fw-semibold">{{ __('ui.customers.notes') }}</label>
                <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $customer->notes) }}</textarea>
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save_changes') }}</button>
            <a href="{{ route('customers.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
