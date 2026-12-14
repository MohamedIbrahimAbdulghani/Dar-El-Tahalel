@extends('layouts.dashboard')

@section('title', __('ui.inventory.create_title'))
@section('page_title', __('ui.inventory.create_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.inventory.create_title') }}</h2>
        <a href="{{ route('inventory-items.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4"><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<div class="lab-card p-4">
    <form method="POST" action="{{ route('inventory-items.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">{{ __('ui.inventory.name') }} <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="category" class="form-label fw-semibold">{{ __('ui.inventory.category') }} <span class="text-danger">*</span></label>
                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category') === $cat->value)>{{ __('ui.inventory.categories.' . $cat->value) }}</option>
                    @endforeach
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="supplier_id" class="form-label fw-semibold">{{ __('ui.inventory.supplier') }}</label>
                <select id="supplier_id" name="supplier_id" class="form-select">
                    <option value="">—</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id') === $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="sku" class="form-label fw-semibold">{{ __('ui.inventory.sku') }}</label>
                <input type="text" id="sku" name="sku" value="{{ old('sku') }}" dir="ltr" class="form-control @error('sku') is-invalid @enderror">
                @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="unit" class="form-label fw-semibold">{{ __('ui.inventory.unit') }} <span class="text-danger">*</span></label>
                <input type="text" id="unit" name="unit" value="{{ old('unit', 'box') }}" class="form-control @error('unit') is-invalid @enderror" required>
                @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="quantity" class="form-label fw-semibold">{{ __('ui.inventory.quantity') }} <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" id="quantity" name="quantity" value="{{ old('quantity', 0) }}" class="form-control @error('quantity') is-invalid @enderror" required>
                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="min_quantity" class="form-label fw-semibold">{{ __('ui.inventory.min_quantity') }} <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" id="min_quantity" name="min_quantity" value="{{ old('min_quantity', 10) }}" class="form-control @error('min_quantity') is-invalid @enderror" required>
                @error('min_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label for="expiry_date" class="form-label fw-semibold">{{ __('ui.inventory.expiry_date') }}</label>
                <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" class="form-control">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save') }}</button>
            <a href="{{ route('inventory-items.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
