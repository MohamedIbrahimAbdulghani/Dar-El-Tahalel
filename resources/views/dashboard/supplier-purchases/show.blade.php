@extends('layouts.dashboard')

@section('title', __('ui.supplier_purchases.details_title'))
@section('page_title', __('ui.supplier_purchases.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $supplierPurchase->supplier?->name ?? '—' }}</h2>
            <span class="badge-lab-blue">{{ number_format((float) $supplierPurchase->amount, 2) }} {{ __('ui.public.currency') }}</span>
        </div>
        <a href="{{ route('supplier-purchases.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
<div class="lab-card p-4">
    <div class="row g-3">
        <div class="col-md-6"><div class="small text-muted-brand">{{ __('ui.supplier_purchases.purchase_date') }}</div><div class="fw-semibold" dir="ltr">{{ $supplierPurchase->purchase_date?->format('Y-m-d') ?? '—' }}</div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.supplier_purchases.notes') }}</div><div>{{ $supplierPurchase->notes ?: '—' }}</div></div>
    </div>
</div>
@endsection
