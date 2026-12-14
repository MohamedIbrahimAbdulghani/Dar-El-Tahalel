@extends('layouts.dashboard')

@section('title', __('ui.transactions.create_title'))
@section('page_title', __('ui.transactions.create_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.transactions.create_title') }}</h2>
        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4"><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<div class="lab-card p-4">
    <form method="POST" action="{{ route('transactions.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-4"><label for="type" class="form-label fw-semibold">{{ __('ui.transactions.type') }} <span class="text-danger">*</span></label><select id="type" name="type" class="form-select" required>@foreach ($types as $t)<option value="{{ $t->value }}" @selected(old('type') === $t->value)>{{ __('ui.transactions.types.' . $t->value) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label for="amount" class="form-label fw-semibold">{{ __('ui.transactions.amount') }} <span class="text-danger">*</span></label><input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount') }}" class="form-control" required></div>
            <div class="col-md-4"><label for="transaction_date" class="form-label fw-semibold">{{ __('ui.transactions.transaction_date') }} <span class="text-danger">*</span></label><input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="form-control" required></div>
            <div class="col-md-4"><label for="category" class="form-label fw-semibold">{{ __('ui.transactions.category') }} <span class="text-danger">*</span></label><input type="text" id="category" name="category" value="{{ old('category', 'lab_test') }}" class="form-control" required></div>
            <div class="col-md-4"><label for="payment_method" class="form-label fw-semibold">{{ __('ui.transactions.payment_method') }} <span class="text-danger">*</span></label><select id="payment_method" name="payment_method" class="form-select" required>@foreach (['cash', 'card', 'vodafone_cash', 'bank_transfer'] as $pm)<option value="{{ $pm }}" @selected(old('payment_method') === $pm)>{{ $pm }}</option>@endforeach</select></div>
            <div class="col-md-4"><label for="customer_id" class="form-label fw-semibold">{{ __('ui.home_visits.customer') }}</label><select id="customer_id" name="customer_id" class="form-select"><option value="">—</option>@foreach ($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id') === $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label for="supplier_id" class="form-label fw-semibold">{{ __('ui.suppliers.name') }}</label><select id="supplier_id" name="supplier_id" class="form-select"><option value="">—</option>@foreach ($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id') === $s->id)>{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-12"><label for="description" class="form-label fw-semibold">{{ __('ui.transactions.description') }}</label><textarea id="description" name="description" rows="2" class="form-control">{{ old('description') }}</textarea></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save') }}</button><a href="{{ route('transactions.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a></div>
    </form>
</div>
@endsection
