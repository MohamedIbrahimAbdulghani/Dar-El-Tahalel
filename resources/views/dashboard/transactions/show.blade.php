@extends('layouts.dashboard')

@section('title', __('ui.transactions.details_title'))
@section('page_title', __('ui.transactions.details_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ number_format((float) $transaction->amount, 2) }} {{ __('ui.public.currency') }}</h2>
            <span class="badge-lab-blue">{{ __('ui.transactions.types.' . ($transaction->type?->value ?? 'income')) }}</span>
        </div>
        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
<div class="lab-card p-4">
    <div class="row g-3">
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.transactions.transaction_date') }}</div><div class="fw-semibold" dir="ltr">{{ $transaction->transaction_date?->format('Y-m-d') ?? '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.transactions.category') }}</div><div class="fw-semibold">{{ $transaction->category }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.transactions.payment_method') }}</div><div class="fw-semibold">{{ $transaction->payment_method }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.transactions.party') }}</div><div class="fw-semibold">{{ $transaction->customer?->name ?? $transaction->supplier?->name ?? '—' }}</div></div>
        <div class="col-md-4"><div class="small text-muted-brand">{{ __('ui.stock_movements.user') }}</div><div class="fw-semibold">{{ $transaction->user?->name ?? '—' }}</div></div>
        <div class="col-12"><div class="small text-muted-brand">{{ __('ui.transactions.description') }}</div><div>{{ $transaction->description ?: '—' }}</div></div>
    </div>
</div>
@endsection
