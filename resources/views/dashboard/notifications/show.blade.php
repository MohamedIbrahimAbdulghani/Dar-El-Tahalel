@extends('layouts.dashboard')

@section('title', __('ui.notifications.details_title'))
@section('page_title', __('ui.notifications.details_title'))

@push('styles')
    @if (! (session('success') || session('error')))
        <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    @endif
@endpush

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
@endphp

<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="btn-icon-surface {{ $item['color_class'] }} flex-shrink-0">
                <i class="fa-solid {{ $item['icon'] }}"></i>
            </span>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h2 class="h5 fw-bold mb-0">{{ $item['title'] }}</h2>
                    <span class="badge-lab-neutral">{{ $item['type_label'] }}</span>
                    @if ($item['is_read'])
                        <span class="badge-lab-green">{{ __('ui.notifications.read') }}</span>
                    @else
                        <span class="badge-lab-blue">{{ __('ui.notifications.unread') }}</span>
                    @endif
                </div>
                <p class="text-muted-brand small mb-0">
                    <i class="fa-regular fa-clock me-1"></i>
                    <span dir="ltr">{{ $item['formatted_time'] }}</span>
                    ({{ $item['relative_time'] }})
                </p>
            </div>
        </div>
        <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-lab-outline">
            <i class="fa-solid fa-arrow-{{ $isRtl ? 'right' : 'left' }} me-1"></i>
            {{ __('ui.notifications.back_to_center') }}
        </a>
    </div>
</div>

<div class="lab-card p-4">
    <div class="mb-4">
        <div class="small text-muted-brand mb-1">{{ __('ui.notifications.message_label') }}</div>
        <p class="fs-6 mb-0">{{ $item['message'] }}</p>
    </div>

    <div class="d-flex flex-wrap gap-2 pt-3 border-top">
        @if (! empty($item['related_url']))
            <a href="{{ $item['related_url'] }}" class="btn btn-sm btn-lab-primary">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>
                {{ __('ui.notifications.open_related') }}
            </a>
        @endif

        @if ($item['is_read'])
            <form method="POST" action="{{ route('notifications.mark-unread', $notification) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="from_show" value="1">
                <button type="submit" class="btn btn-sm btn-lab-outline">
                    <i class="fa-regular fa-envelope me-1"></i>
                    {{ __('ui.notifications.mark_unread') }}
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('notifications.mark-read', $notification) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-lab-secondary">
                    <i class="fa-solid fa-check me-1"></i>
                    {{ __('ui.notifications.mark_read') }}
                </button>
            </form>
        @endif

        <button type="button" class="btn btn-sm btn-outline-danger rounded-3" data-bs-toggle="modal" data-bs-target="#deleteSingleNotificationModal">
            <i class="fa-solid fa-trash-can me-1"></i>
            {{ __('ui.notifications.delete') }}
        </button>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteSingleNotificationModal" tabindex="-1" aria-labelledby="deleteSingleNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteSingleNotificationModalLabel">{{ __('ui.notifications.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.notifications.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.notifications.delete_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.notifications.cancel') }}
                </button>
                <form method="POST" action="{{ route('notifications.destroy', $notification) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger rounded-3">
                        <i class="fa-solid fa-trash-can me-1"></i>
                        {{ __('ui.notifications.confirm_delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @if (! (session('success') || session('error')))
        <script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
        <script src="{{ asset('vendor/toastr/toastr.min.js') }}" defer></script>
    @endif
@endpush
