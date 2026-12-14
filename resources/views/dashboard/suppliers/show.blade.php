@extends('layouts.dashboard')

@section('title', __('ui.suppliers.details_title'))
@section('page_title', __('ui.suppliers.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; $currency = __('ui.public.currency'); @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $supplier->name }}</h2>
            <span class="badge-lab-blue">{{ __('ui.suppliers.balance') }}: {{ number_format($balance, 2) }} {{ $currency }}</span>
        </div>
        <div class="d-flex gap-2">
            @can('suppliers.edit')
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square me-1"></i>{{ __('ui.crud.edit') }}</a>
            @endcan
            <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
        </div>
    </div>
</div>
<div class="lab-card p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.suppliers.phone') }}</div><div class="fw-semibold" dir="ltr">{{ $supplier->phone }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.suppliers.contact_person') }}</div><div class="fw-semibold">{{ $supplier->contact_person ?: '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.suppliers.email') }}</div><div class="fw-semibold" dir="ltr">{{ $supplier->email ?: '—' }}</div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.suppliers.address') }}</div><div>{{ $supplier->address ?: '—' }}</div></div>
    </div>
</div>
<div class="lab-card p-4">
    <h3 class="h6 fw-bold mb-3">{{ __('ui.sidebar.supplier_purchases') }}</h3>
    @if ($supplier->purchases->isEmpty())
        <div class="text-muted-brand small">{{ __('ui.supplier_purchases.empty_table') }}</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>{{ __('ui.supplier_purchases.purchase_date') }}</th><th>{{ __('ui.supplier_purchases.amount') }}</th><th>{{ __('ui.supplier_purchases.notes') }}</th></tr></thead>
                <tbody>
                    @foreach ($supplier->purchases as $p)
                        <tr>
                            <td class="small" dir="ltr">{{ $p->purchase_date?->format('Y-m-d') ?? '—' }}</td>
                            <td class="fw-semibold">{{ number_format((float) $p->amount, 2) }} {{ $currency }}</td>
                            <td class="small">{{ $p->notes ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
