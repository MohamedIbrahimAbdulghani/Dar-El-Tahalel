@extends('layouts.dashboard')

@section('title', __('ui.settings.title'))
@section('page_title', __('ui.settings.title'))

@push('styles')
    <link href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    @if (! (session('success') || session('error') || session('warning')))
        <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    @endif
@endpush

@section('content')
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.settings.title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.settings.subtitle') }}</p>
        </div>
        @can('settings.create')
            <a href="{{ route('settings.create') }}" class="btn btn-lab-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>{{ __('ui.settings.create_button') }}</a>
        @endcan
    </div>
</div>

<div class="lab-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="settingsTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.settings.key') }}</th>
                    <th>{{ __('ui.settings.value') }}</th>
                    <th>{{ __('ui.settings.updated_at') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="deleteSettingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">{{ __('ui.settings.delete_confirm_title') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><p class="mb-0">{{ __('ui.settings.delete_confirm_body') }}</p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">{{ __('ui.crud.cancel') }}</button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteSettingBtn"><i class="fa-solid fa-trash-can me-1"></i>{{ __('ui.crud.delete') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @if (! (session('success') || session('error') || session('warning')))
        <script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
        <script src="{{ asset('vendor/toastr/toastr.min.js') }}" defer></script>
    @endif
    <script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}" defer></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.bootstrap5.min.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            var pendingDeleteUrl = null;
            var deleteModalEl = document.getElementById('deleteSettingModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;
            var canEdit = @json(auth()->user()?->can('settings.edit') ?? false);
            var canDelete = @json(auth()->user()?->can('settings.delete') ?? false);

            function escapeHtml(text) { return $('<div>').text(text == null ? '' : String(text)).html(); }

            var table = $('#settingsTable').DataTable({
                processing: true, serverSide: true, ajax: @json(route('settings.index')),
                columns: [
                    { data: 'key', name: 'key', render: function (d) { return '<span class="fw-semibold" dir="ltr">' + escapeHtml(d) + '</span>'; } },
                    { data: 'value', name: 'value', render: function (d) { return '<span class="small">' + escapeHtml(d) + '</span>'; } },
                    { data: 'updated_at', name: 'updated_at', render: function (d) { return '<span class="small text-muted-brand" dir="ltr">' + escapeHtml(d) + '</span>'; } },
                    {
                        data: 'id', orderable: false, searchable: false, className: 'text-end',
                        render: function (d, t, row) {
                            var html = '<div class="d-inline-flex gap-1">';
                            html += '<a href="' + escapeHtml(row.show_url) + '" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-eye"></i></a>';
                            if (canEdit) html += '<a href="' + escapeHtml(row.edit_url) + '" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square"></i></a>';
                            if (canDelete) html += '<button type="button" class="btn btn-sm btn-outline-danger rounded-3 js-delete-setting" data-url="' + escapeHtml(row.destroy_url) + '"><i class="fa-solid fa-trash-can"></i></button>';
                            return html + '</div>';
                        }
                    }
                ],
                language: {
                    search: '', searchPlaceholder: @json(__('ui.settings.search_placeholder')),
                    lengthMenu: @json(__('ui.datatables.length_menu')), info: @json(__('ui.datatables.info')),
                    infoEmpty: @json(__('ui.datatables.info_empty')), emptyTable: @json(__('ui.settings.empty_table')),
                    zeroRecords: @json(__('ui.settings.empty_table')), loadingRecords: @json(__('ui.datatables.loading')),
                    processing: @json(__('ui.datatables.loading')), paginate: { previous: @json(__('ui.datatables.previous')), next: @json(__('ui.datatables.next')) }
                }
            });

            $('#settingsTable').on('click', '.js-delete-setting', function () { pendingDeleteUrl = $(this).data('url'); if (deleteModal) deleteModal.show(); });
            $('#confirmDeleteSettingBtn').on('click', function () {
                if (!pendingDeleteUrl) return;
                var $btn = $(this).prop('disabled', true);
                fetch(pendingDeleteUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { if (!r.ok) throw new Error('Failed'); return r.json(); })
                    .then(function (d) { if (deleteModal) deleteModal.hide(); pendingDeleteUrl = null; if (typeof toastr !== 'undefined') toastr.success(d.message); table.ajax.reload(null, false); })
                    .catch(function () { if (typeof toastr !== 'undefined') toastr.error(@json(__('ui.datatables.action_error'))); })
                    .finally(function () { $btn.prop('disabled', false); });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('settings', function () { table.ajax.reload(null, false); });
            }
        });
    </script>
@endpush
