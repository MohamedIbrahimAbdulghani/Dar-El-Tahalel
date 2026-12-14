@extends('layouts.dashboard')

@section('title', __('ui.sidebar.transactions'))
@section('page_title', __('ui.sidebar.transactions') . ' — ' . __('ui.crud.create'))

@section('content')
<div class="lab-card lab-card-dome">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.sidebar.transactions') }}</h2>
            <span class="badge-lab-blue">{{ __('ui.crud.create') }}</span>
        </div>
        @if ('create' !== 'index')
            <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-lab-outline">
                {{ __('ui.crud.back_to_list') }}
            </a>
        @endif
    </div>
</div>
@endsection
