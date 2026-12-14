@extends('layouts.dashboard')

@section('title', __('ui.stock_movements.create_title'))
@section('page_title', __('ui.stock_movements.create_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.stock_movements.create_title') }}</h2>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4"><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<div class="lab-card p-4">
    <form method="POST" action="{{ route('stock-movements.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="inventory_item_id" class="form-label fw-semibold">{{ __('ui.stock_movements.item') }} <span class="text-danger">*</span></label>
                <select id="inventory_item_id" name="inventory_item_id" class="form-select @error('inventory_item_id') is-invalid @enderror" required>
                    @foreach ($inventoryItems as $item)
                        <option value="{{ $item->id }}" @selected(old('inventory_item_id') === $item->id)>{{ $item->name }} ({{ $item->quantity }} {{ $item->unit }})</option>
                    @endforeach
                </select>
                @error('inventory_item_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label for="type" class="form-label fw-semibold">{{ __('ui.stock_movements.type') }} <span class="text-danger">*</span></label>
                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                    @foreach ($types as $t)
                        <option value="{{ $t->value }}" @selected(old('type') === $t->value)>{{ __('ui.stock_movements.types.' . $t->value) }}</option>
                    @endforeach
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label for="quantity" class="form-label fw-semibold">{{ __('ui.stock_movements.quantity') }} <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0.01" id="quantity" name="quantity" value="{{ old('quantity') }}" class="form-control @error('quantity') is-invalid @enderror" required>
                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="notes" class="form-label fw-semibold">{{ __('ui.stock_movements.notes') }}</label>
                <textarea id="notes" name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save') }}</button>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
