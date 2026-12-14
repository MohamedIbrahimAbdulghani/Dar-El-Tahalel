@extends('layouts.dashboard')

@section('title', __('ui.users.details_title'))
@section('page_title', __('ui.users.details_title'))

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $isSelf = auth()->id() === $user->id;
    $roleName = $user->roles->first()?->name ?? 'staff';
    $roleBadge = match ($roleName) {
        'owner' => 'badge-lab-blue',
        'accountant' => 'badge-lab-green',
        default => 'badge-lab-neutral',
    };
@endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="h5 fw-bold mb-0">{{ $user->name }}</h2>
                <span class="{{ $roleBadge }}">{{ __('ui.users.roles.' . $roleName) }}</span>
                @if ($user->is_active)
                    <span class="badge-lab-green">{{ __('ui.users.active') }}</span>
                @else
                    <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-semibold">{{ __('ui.users.inactive') }}</span>
                @endif
            </div>
            <p class="text-muted-brand small mb-0">{{ $user->email }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-lab-secondary">
                <i class="fa-solid fa-pen-to-square me-1"></i>
                {{ __('ui.crud.edit') }}
            </a>
            @if (! $isSelf)
                <form method="POST" action="{{ route('users.toggle-active', $user) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-lab-outline">
                        <i class="fa-solid {{ $user->is_active ? 'fa-user-slash' : 'fa-user-check' }} me-1"></i>
                        {{ $user->is_active ? __('ui.users.deactivate') : __('ui.users.activate') }}
                    </button>
                </form>
            @endif
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-lab-outline">
                <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
                {{ __('ui.crud.back_to_list') }}
            </a>
        </div>
    </div>
</div>

<div class="lab-card p-4">
    <div class="row g-3">
        <div class="col-md-6">
            <div class="small text-muted-brand">{{ __('ui.users.name') }}</div>
            <div class="fw-semibold">{{ $user->name }}</div>
        </div>
        <div class="col-md-6">
            <div class="small text-muted-brand">{{ __('ui.users.phone') }}</div>
            <div class="fw-semibold" dir="ltr">{{ $user->phone }}</div>
        </div>
        <div class="col-md-6">
            <div class="small text-muted-brand">{{ __('ui.users.email') }}</div>
            <div class="fw-semibold" dir="ltr">{{ $user->email }}</div>
        </div>
        <div class="col-md-6">
            <div class="small text-muted-brand">{{ __('ui.users.created_at') }}</div>
            <div class="fw-semibold" dir="ltr">{{ $user->created_at?->format('Y-m-d H:i') ?? '—' }}</div>
        </div>
    </div>
</div>
@endsection
