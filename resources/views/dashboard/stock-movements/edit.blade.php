@extends('layouts.dashboard')

@section('title', __('ui.stock_movements.edit_title'))
@section('page_title', __('ui.stock_movements.edit_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.stock_movements.edit_title') }} — {{ $stockMovement->inventoryItem?->name }}</h2>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
<div class="lab-card p-4">
    <form method="POST" action="{{ route('stock-movements.update', $stockMovement) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="notes" class="form-label fw-semibold">{{ __('ui.stock_movements.notes') }}</label>
            <textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes', $stockMovement->notes) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save_changes') }}</button>
            <a href="{{ route('stock-movements.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
