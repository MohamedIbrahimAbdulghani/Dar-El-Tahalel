@extends('layouts.dashboard')

@section('title', __('ui.sidebar.supplier_purchases'))
@section('page_title', __('ui.sidebar.supplier_purchases') . ' — ' . __('ui.crud.details'))

@section('content')
<div class="lab-card lab-card-dome">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.sidebar.supplier_purchases') }}</h2>
            <span class="badge-lab-blue">{{ __('ui.crud.details') }}</span>
        </div>
        @if ('show' !== 'index')
            <a href="{{ route('supplier-purchases.index') }}" class="btn btn-sm btn-lab-outline">
                {{ __('ui.crud.back_to_list') }}
            </a>
        @endif
    </div>
</div>
@endsection
