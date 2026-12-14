@extends('layouts.dashboard')

@section('title', __('ui.sidebar.contact_messages'))
@section('page_title', __('ui.sidebar.contact_messages'))

@push('styles')
    <link href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    @if (! (session('success') || session('error')))
        <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    @endif
@endpush

@section('content')
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.sidebar.contact_messages') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.contact_messages.subtitle') }}</p>
        </div>
        <span class="badge-lab-blue">{{ __('ui.crud.list') }}</span>
    </div>
</div>

<div class="lab-card p-4">
    <div class="table-responsive">
        <table id="contactMessagesTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.contact_messages.name') }}</th>
                    <th>{{ __('ui.contact_messages.phone') }}</th>
                    <th>{{ __('ui.contact_messages.email') }}</th>
                    <th>{{ __('ui.contact_messages.status') }}</th>
                    <th>{{ __('ui.contact_messages.received_at') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteMessageModal" tabindex="-1" aria-labelledby="deleteMessageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteMessageModalLabel">{{ __('ui.contact_messages.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.contact_messages.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.contact_messages.delete_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.contact_messages.cancel') }}
                </button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteMessageBtn">
                    <i class="fa-solid fa-trash-can me-1"></i>
                    {{ __('ui.contact_messages.confirm_delete') }}
                </button>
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
    <script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}" defer></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.bootstrap5.min.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            var pendingDeleteUrl = null;
            var deleteModalEl = document.getElementById('deleteMessageModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;

            function escapeHtml(text) {
                return $('<div>').text(text == null ? '' : String(text)).html();
            }

            var table = $('#contactMessagesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('contact-messages.index')),
                    type: 'GET'
                },
                order: [[4, 'desc']],
                columns: [
                    {
                        data: 'name',
                        name: 'name',
                        render: function (data, type, row) {
                            var weight = row.is_read ? 'fw-normal' : 'fw-bold';
                            return '<span class="' + weight + '">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'phone',
                        name: 'phone',
                        render: function (data) {
                            return '<span dir="ltr">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'email',
                        name: 'email',
                        render: function (data) {
                            return escapeHtml(data || '—');
                        }
                    },
                    {
                        data: 'is_read',
                        name: 'is_read',
                        searchable: false,
                        render: function (data) {
                            if (data) {
                                return '<span class="badge-lab-green">' + escapeHtml(@json(__('ui.contact_messages.read'))) + '</span>';
                            }
                            return '<span class="badge-lab-blue">' + escapeHtml(@json(__('ui.contact_messages.unread'))) + '</span>';
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function (data) {
                            return '<span class="small text-muted-brand">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'id',
                        orderable: false,
                        searchable: false,
                        className: 'text-end',
                        render: function (data, type, row) {
                            var html = '<div class="d-inline-flex gap-1">';
                            html += '<a href="' + escapeHtml(row.show_url) + '" class="btn btn-sm btn-lab-outline" title="' + escapeHtml(@json(__('ui.components.tables.view'))) + '">';
                            html += '<i class="fa-solid fa-eye"></i>';
                            html += '</a>';

                            if (!row.is_read) {
                                html += '<button type="button" class="btn btn-sm btn-lab-secondary js-mark-read" data-url="' + escapeHtml(row.update_url) + '" title="' + escapeHtml(@json(__('ui.contact_messages.mark_as_read'))) + '">';
                                html += '<i class="fa-solid fa-check-double"></i>';
                                html += '</button>';
                            }

                            html += '<button type="button" class="btn btn-sm btn-danger rounded-3 js-delete-message" data-url="' + escapeHtml(row.destroy_url) + '" title="' + escapeHtml(@json(__('ui.contact_messages.delete'))) + '">';
                            html += '<i class="fa-solid fa-trash-can"></i>';
                            html += '</button>';
                            html += '</div>';
                            return html;
                        }
                    }
                ],
                language: {
                    search: '',
                    searchPlaceholder: @json(__('ui.components.tables.search_placeholder')),
                    emptyTable: @json(__('ui.contact_messages.empty_table')),
                    zeroRecords: @json(__('ui.contact_messages.empty_table')),
                    processing: @json(__('ui.contact_messages.loading')),
                    lengthMenu: @json(__('ui.contact_messages.length_menu')),
                    info: @json(__('ui.contact_messages.info')),
                    infoEmpty: @json(__('ui.contact_messages.info_empty')),
                    paginate: {
                        previous: @json(__('ui.contact_messages.previous')),
                        next: @json(__('ui.contact_messages.next'))
                    }
                }
            });

            $('#contactMessagesTable').on('click', '.js-mark-read', function () {
                var url = $(this).data('url');
                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    data: { is_read: 1 },
                    success: function (res) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || @json(__('ui.contact_messages.updated_success')));
                        }
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(@json(__('ui.contact_messages.action_error')));
                        }
                    }
                });
            });

            $('#contactMessagesTable').on('click', '.js-delete-message', function () {
                pendingDeleteUrl = $(this).data('url');
                if (deleteModal) {
                    deleteModal.show();
                }
            });

            $('#confirmDeleteMessageBtn').on('click', function () {
                if (!pendingDeleteUrl) {
                    return;
                }
                $.ajax({
                    url: pendingDeleteUrl,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    success: function (res) {
                        if (deleteModal) {
                            deleteModal.hide();
                        }
                        pendingDeleteUrl = null;
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.message || @json(__('ui.contact_messages.deleted_success')));
                        }
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        if (deleteModal) {
                            deleteModal.hide();
                        }
                        if (typeof toastr !== 'undefined') {
                            toastr.error(@json(__('ui.contact_messages.action_error')));
                        }
                    }
                });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('contact_messages', function () {
                    table.ajax.reload(null, false);
                });
            }
        });
    </script>
@endpush
