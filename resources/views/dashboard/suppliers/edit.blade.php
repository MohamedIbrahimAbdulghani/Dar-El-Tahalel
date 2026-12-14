@extends('layouts.dashboard')

@section('title', __('ui.suppliers.edit_title'))
@section('page_title', __('ui.suppliers.edit_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.suppliers.edit_title') }} — {{ $supplier->name }}</h2>
        <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4"><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<div class="lab-card p-4">
    <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label for="name" class="form-label fw-semibold">{{ __('ui.suppliers.name') }} <span class="text-danger">*</span></label><input type="text" id="name" name="name" value="{{ old('name', $supplier->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="phone" class="form-label fw-semibold">{{ __('ui.suppliers.phone') }} <span class="text-danger">*</span></label><input type="text" id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}" dir="ltr" class="form-control @error('phone') is-invalid @enderror" required>@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="email" class="form-label fw-semibold">{{ __('ui.suppliers.email') }}</label><input type="email" id="email" name="email" value="{{ old('email', $supplier->email) }}" dir="ltr" class="form-control"></div>
            <div class="col-md-6"><label for="contact_person" class="form-label fw-semibold">{{ __('ui.suppliers.contact_person') }}</label><input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" class="form-control"></div>
            <div class="col-12"><label for="address" class="form-label fw-semibold">{{ __('ui.suppliers.address') }}</label><input type="text" id="address" name="address" value="{{ old('address', $supplier->address) }}" class="form-control"></div>
            <div class="col-12"><div class="form-check form-switch"><input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $supplier->is_active))><label class="form-check-label fw-semibold" for="is_active">{{ __('ui.users.is_active') }}</label></div></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save_changes') }}</button><a href="{{ route('suppliers.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a></div>
    </form>
</div>
@endsection
