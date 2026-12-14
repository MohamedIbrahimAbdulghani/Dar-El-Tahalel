@extends('layouts.dashboard')

@section('title', __('ui.notifications.center_title'))
@section('page_title', __('ui.notifications.center_title'))

@push('styles')
    @if (! (session('success') || session('error')))
        <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    @endif
@endpush

@section('content')
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.notifications.center_title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.notifications.center_subtitle') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-lab-secondary">
                        <i class="fa-solid fa-check-double me-1"></i>
                        {{ __('ui.notifications.mark_all_read') }}
                    </button>
                </form>
            @endif
            @if ($readCount > 0)
                <button type="button" class="btn btn-sm btn-outline-danger rounded-3" data-bs-toggle="modal" data-bs-target="#deleteReadModal">
                    <i class="fa-solid fa-trash-can me-1"></i>
                    {{ __('ui.notifications.delete_all_read') }}
                </button>
            @endif
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="lab-card p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('notifications.index', ['filter' => 'all']) }}" class="btn btn-sm {{ $filter === 'all' ? 'btn-lab-primary' : 'btn-lab-outline' }}">
            {{ __('ui.notifications.filter_all') }}
            <span class="badge bg-secondary bg-opacity-25 text-reset ms-1">{{ $totalCount }}</span>
        </a>
        <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ $filter === 'unread' ? 'btn-lab-primary' : 'btn-lab-outline' }}">
            {{ __('ui.notifications.filter_unread') }}
            <span class="badge bg-secondary bg-opacity-25 text-reset ms-1">{{ $unreadCount }}</span>
        </a>
        <a href="{{ route('notifications.index', ['filter' => 'read']) }}" class="btn btn-sm {{ $filter === 'read' ? 'btn-lab-primary' : 'btn-lab-outline' }}">
            {{ __('ui.notifications.filter_read') }}
            <span class="badge bg-secondary bg-opacity-25 text-reset ms-1">{{ $readCount }}</span>
        </a>
    </div>
</div>

{{-- Notifications List --}}
<div class="lab-card p-3 p-md-4">
    @if ($notifications->isEmpty())
        <div class="text-center py-5">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-brand-blue mb-3" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-bell-slash fa-lg"></i>
            </div>
            <h3 class="h6 fw-bold mb-1">{{ __('ui.notifications.empty_title') }}</h3>
            <p class="text-muted-brand small mb-0">{{ __('ui.notifications.empty_desc') }}</p>
        </div>
    @else
        <div class="list-group list-group-flush">
            @foreach ($notifications as $item)
                <div class="list-group-item bg-transparent px-2 py-3 {{ ! $item['is_read'] ? 'border-start border-3 border-primary bg-primary bg-opacity-10 rounded-3 mb-2' : '' }}">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <a href="{{ $item['show_url'] }}" class="text-decoration-none text-reset d-flex align-items-start gap-3 flex-grow-1">
                            <span class="btn-icon-surface {{ $item['color_class'] }} flex-shrink-0">
                                <i class="fa-solid {{ $item['icon'] }}"></i>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="fw-bold">{{ $item['title'] }}</span>
                                    <span class="badge-lab-neutral small">{{ $item['type_label'] }}</span>
                                    @if (! $item['is_read'])
                                        <span class="badge-lab-blue small">{{ __('ui.notifications.unread') }}</span>
                                    @endif
                                </div>
                                <p class="text-muted-brand small mb-1">{{ $item['message'] }}</p>
                                <small class="text-muted-brand">
                                    <i class="fa-regular fa-clock me-1"></i>
                                    {{ $item['relative_time'] }}
                                    (<span dir="ltr">{{ $item['formatted_time'] }}</span>)
                                </small>
                            </div>
                        </a>

                        <div class="d-flex align-items-center gap-1 flex-shrink-0">
                            @if ($item['is_read'])
                                <form method="POST" action="{{ route('notifications.mark-unread', $item['id']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-lab-outline" title="{{ __('ui.notifications.mark_unread') }}">
                                        <i class="fa-regular fa-envelope"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('notifications.mark-read', $item['id']) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-lab-secondary" title="{{ __('ui.notifications.mark_read') }}">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                            @endif

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger rounded-3 js-delete-notification"
                                data-action="{{ route('notifications.destroy', $item['id']) }}"
                                title="{{ __('ui.notifications.delete') }}"
                            >
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

{{-- Delete Single Notification Modal --}}
<div class="modal fade" id="deleteNotificationModal" tabindex="-1" aria-labelledby="deleteNotificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteNotificationModalLabel">{{ __('ui.notifications.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.notifications.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.notifications.delete_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.notifications.cancel') }}
                </button>
                <form method="POST" id="deleteNotificationForm" action="">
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

{{-- Delete All Read Notifications Modal --}}
<div class="modal fade" id="deleteReadModal" tabindex="-1" aria-labelledby="deleteReadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteReadModalLabel">{{ __('ui.notifications.delete_read_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.notifications.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.notifications.delete_read_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.notifications.cancel') }}
                </button>
                <form method="POST" action="{{ route('notifications.delete-read') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger rounded-3">
                        <i class="fa-solid fa-trash-can me-1"></i>
                        {{ __('ui.notifications.delete_all_read') }}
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modalEl = document.getElementById('deleteNotificationModal');
            var formEl = document.getElementById('deleteNotificationForm');
            var modal = modalEl ? new bootstrap.Modal(modalEl) : null;

            document.querySelectorAll('.js-delete-notification').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (formEl) {
                        formEl.setAttribute('action', btn.getAttribute('data-action') || '');
                    }
                    if (modal) {
                        modal.show();
                    }
                });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('notifications', function () {
                    window.location.reload();
                });
            }
        });
    </script>
@endpush
