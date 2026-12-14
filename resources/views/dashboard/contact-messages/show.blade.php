@extends('layouts.dashboard')

@section('title', __('ui.sidebar.contact_messages') . ' — ' . __('ui.crud.details'))
@section('page_title', __('ui.sidebar.contact_messages') . ' — ' . __('ui.crud.details'))

@section('content')
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $contactMessage->name }}</h2>
            @if ($contactMessage->is_read)
                <span class="badge-lab-green">{{ __('ui.contact_messages.read') }}</span>
            @else
                <span class="badge-lab-blue">{{ __('ui.contact_messages.unread') }}</span>
            @endif
        </div>
        <a href="{{ route('contact-messages.index') }}" class="btn btn-sm btn-lab-outline">
            <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} me-1"></i>
            {{ __('ui.crud.back_to_list') }}
        </a>
    </div>
</div>

<div class="lab-card p-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="small text-muted-brand mb-1">{{ __('ui.contact_messages.phone') }}</div>
            <div class="fw-semibold" dir="ltr">{{ $contactMessage->phone }}</div>
        </div>
        <div class="col-md-4">
            <div class="small text-muted-brand mb-1">{{ __('ui.contact_messages.email') }}</div>
            <div class="fw-semibold">{{ $contactMessage->email ?? '—' }}</div>
        </div>
        <div class="col-md-4">
            <div class="small text-muted-brand mb-1">{{ __('ui.contact_messages.received_at') }}</div>
            <div class="fw-semibold">{{ $contactMessage->created_at?->format('Y-m-d H:i') ?? '—' }}</div>
        </div>
    </div>

    <div class="mb-4">
        <div class="small text-muted-brand mb-2">{{ __('ui.contact_messages.message_body') }}</div>
        <div class="p-3 rounded-3 border bg-body-tertiary" style="white-space: pre-line;">{{ $contactMessage->message }}</div>
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top">
        <form method="POST" action="{{ route('contact-messages.update', $contactMessage) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="is_read" value="{{ $contactMessage->is_read ? 0 : 1 }}">
            <button type="submit" class="btn btn-sm btn-lab-outline">
                <i class="fa-solid {{ $contactMessage->is_read ? 'fa-envelope' : 'fa-check-double' }} me-1"></i>
                {{ $contactMessage->is_read ? __('ui.contact_messages.mark_as_unread') : __('ui.contact_messages.mark_as_read') }}
            </button>
        </form>

        <button type="button" class="btn btn-sm btn-danger rounded-3" data-bs-toggle="modal" data-bs-target="#deleteSingleMessageModal">
            <i class="fa-solid fa-trash-can me-1"></i>
            {{ __('ui.contact_messages.delete') }}
        </button>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteSingleMessageModal" tabindex="-1" aria-labelledby="deleteSingleMessageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteSingleMessageModalLabel">{{ __('ui.contact_messages.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.contact_messages.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.contact_messages.delete_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.contact_messages.cancel') }}
                </button>
                <form method="POST" action="{{ route('contact-messages.destroy', $contactMessage) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger rounded-3">
                        <i class="fa-solid fa-trash-can me-1"></i>
                        {{ __('ui.contact_messages.confirm_delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
