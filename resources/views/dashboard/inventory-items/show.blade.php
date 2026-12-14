@extends('layouts.dashboard')

@section('title', __('ui.inventory.details_title'))
@section('page_title', __('ui.inventory.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $inventoryItem->name }}</h2>
            <span class="badge-lab-neutral">{{ __('ui.inventory.categories.' . ($inventoryItem->category?->value ?? 'test_kits')) }}</span>
        </div>
        <div class="d-flex gap-2">
            @can('inventory.edit')
                <a href="{{ route('inventory-items.edit', $inventoryItem) }}" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square me-1"></i>{{ __('ui.crud.edit') }}</a>
            @endcan
            <a href="{{ route('inventory-items.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
        </div>
    </div>
</div>
<div class="lab-card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.inventory.sku') }}</div><div class="fw-semibold" dir="ltr">{{ $inventoryItem->sku ?: '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.inventory.supplier') }}</div><div class="fw-semibold">{{ $inventoryItem->supplier?->name ?? '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.inventory.expiry_date') }}</div><div class="fw-semibold" dir="ltr">{{ $inventoryItem->expiry_date?->format('Y-m-d') ?? '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.inventory.quantity') }}</div><div class="fw-bold text-brand-blue">{{ $inventoryItem->quantity }} {{ $inventoryItem->unit }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.inventory.min_quantity') }}</div><div class="fw-semibold">{{ $inventoryItem->min_quantity }} {{ $inventoryItem->unit }}</div></div>
    </div>
</div>
<div class="lab-card p-4">
    <h3 class="h6 fw-bold mb-3">{{ __('ui.sidebar.stock_movements') }}</h3>
    @if ($inventoryItem->stockMovements->isEmpty())
        <div class="text-muted-brand small">{{ __('ui.stock_movements.empty_table') }}</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>{{ __('ui.stock_movements.type') }}</th><th>{{ __('ui.stock_movements.quantity') }}</th><th>{{ __('ui.stock_movements.user') }}</th><th>{{ __('ui.stock_movements.notes') }}</th><th>{{ __('ui.stock_movements.created_at') }}</th></tr></thead>
                <tbody>
                    @foreach ($inventoryItem->stockMovements as $m)
                        <tr>
                            <td><span class="badge-lab-blue">{{ __('ui.stock_movements.types.' . ($m->type?->value ?? 'in')) }}</span></td>
                            <td class="fw-semibold">{{ $m->quantity }}</td>
                            <td class="small">{{ $m->user?->name ?? '—' }}</td>
                            <td class="small">{{ $m->notes ?: '—' }}</td>
                            <td class="small text-muted-brand" dir="ltr">{{ $m->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
