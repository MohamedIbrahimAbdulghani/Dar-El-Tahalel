@extends('layouts.dashboard')

@section('title', __('ui.stock_movements.details_title'))
@section('page_title', __('ui.stock_movements.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $stockMovement->inventoryItem?->name ?? '—' }}</h2>
            <span class="badge-lab-blue">{{ __('ui.stock_movements.types.' . ($stockMovement->type?->value ?? 'in')) }}</span>
        </div>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
<div class="lab-card p-4">
    <div class="row g-3">
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.stock_movements.quantity') }}</div><div class="fw-bold">{{ $stockMovement->quantity }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.stock_movements.user') }}</div><div class="fw-semibold">{{ $stockMovement->user?->name ?? '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.stock_movements.created_at') }}</div><div class="fw-semibold" dir="ltr">{{ $stockMovement->created_at?->format('Y-m-d H:i') ?? '—' }}</div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.stock_movements.notes') }}</div><div>{{ $stockMovement->notes ?: '—' }}</div></div>
    </div>
</div>
@endsection
