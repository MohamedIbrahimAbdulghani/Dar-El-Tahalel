@extends('layouts.dashboard')

@section('title', __('ui.supplier_purchases.create_title'))
@section('page_title', __('ui.supplier_purchases.create_title'))

@section('content')
@php $isRtl = app()->getLocale() === 'ar'; @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h2 class="h5 fw-bold mb-0">{{ __('ui.supplier_purchases.create_title') }}</h2>
        <a href="{{ route('supplier-purchases.index') }}" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>{{ __('ui.crud.back_to_list') }}</a>
    </div>
</div>
@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-4"><ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div>
@endif
<div class="lab-card p-4">
    <form method="POST" action="{{ route('supplier-purchases.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label for="supplier_id" class="form-label fw-semibold">{{ __('ui.supplier_purchases.supplier') }} <span class="text-danger">*</span></label><select id="supplier_id" name="supplier_id" class="form-select" required>@foreach ($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id') === $s->id)>{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label for="amount" class="form-label fw-semibold">{{ __('ui.supplier_purchases.amount') }} <span class="text-danger">*</span></label><input type="number" step="0.01" min="0.01" id="amount" name="amount" value="{{ old('amount') }}" class="form-control" required></div>
            <div class="col-md-3"><label for="purchase_date" class="form-label fw-semibold">{{ __('ui.supplier_purchases.purchase_date') }} <span class="text-danger">*</span></label><input type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}" class="form-control" required></div>
            <div class="col-12"><label for="notes" class="form-label fw-semibold">{{ __('ui.supplier_purchases.notes') }}</label><textarea id="notes" name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-lab-primary"><i class="fa-solid fa-floppy-disk me-1"></i>{{ __('ui.crud.save') }}</button><a href="{{ route('supplier-purchases.index') }}" class="btn btn-lab-outline">{{ __('ui.crud.cancel') }}</a></div>
    </form>
</div>
@endsection
