@extends('layouts.dashboard')

@section('title', __('ui.users.create_title'))
@section('page_title', __('ui.users.create_title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.users.create_title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.users.create_subtitle') }}</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-lab-outline">
            <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
            {{ __('ui.crud.back_to_list') }}
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4">
        <div class="fw-bold mb-1">{{ __('ui.users.validation_summary') }}</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="lab-card p-4">
    <form method="POST" action="{{ route('users.store') }}" id="createUserForm">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">{{ __('ui.users.name') }} <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold">{{ __('ui.users.phone') }} <span class="text-danger">*</span></label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" dir="ltr" class="form-control @error('phone') is-invalid @enderror" required>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">{{ __('ui.users.email') }} <span class="text-danger">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" dir="ltr" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="role" class="form-label fw-semibold">{{ __('ui.users.role') }} <span class="text-danger">*</span></label>
                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" @selected(old('role', 'staff') === $role->value)>
                            {{ __('ui.users.roles.' . $role->value) }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold">{{ __('ui.users.password') }} <span class="text-danger">*</span></label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                    <label class="form-check-label fw-semibold" for="is_active">{{ __('ui.users.is_active') }}</label>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary" id="saveUserBtn">
                <i class="fa-solid fa-floppy-disk me-1"></i>
                {{ __('ui.users.save_button') }}
            </button>
            <a href="{{ route('users.index') }}" class="btn btn-lab-outline">{{ __('ui.users.cancel') }}</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('createUserForm');
        var btn = document.getElementById('saveUserBtn');
        if (form && btn) {
            form.addEventListener('submit', function () {
                btn.disabled = true;
            });
        }
    });
</script>
@endpush
