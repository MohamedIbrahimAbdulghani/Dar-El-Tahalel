@extends('layouts.dashboard')

@section('title', __('ui.suppliers.title'))
@section('page_title', __('ui.suppliers.title'))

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
            <h2 class="h5 fw-bold mb-1">{{ __('ui.suppliers.title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.suppliers.subtitle') }}</p>
        </div>
        @can('suppliers.create')
            <a href="{{ route('suppliers.create') }}" class="btn btn-lab-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>{{ __('ui.suppliers.create_button') }}</a>
        @endcan
    </div>
</div>

<div class="lab-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="suppliersTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.suppliers.name') }}</th>
                    <th>{{ __('ui.suppliers.phone') }}</th>
                    <th>{{ __('ui.suppliers.contact_person') }}</th>
                    <th>{{ __('ui.suppliers.balance') }}</th>
                    <th>{{ __('ui.users.status') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="deleteSupplierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">{{ __('ui.suppliers.delete_confirm_title') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><p class="mb-0">{{ __('ui.suppliers.delete_confirm_body') }}</p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">{{ __('ui.crud.cancel') }}</button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteSupplierBtn"><i class="fa-solid fa-trash-can me-1"></i>{{ __('ui.crud.delete') }}</button>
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
            var deleteModalEl = document.getElementById('deleteSupplierModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;
            var canEdit = @json(auth()->user()?->can('suppliers.edit') ?? false);
            var canDelete = @json(auth()->user()?->can('suppliers.delete') ?? false);
            var currency = @json(__('ui.public.currency'));

            function escapeHtml(text) { return $('<div>').text(text == null ? '' : String(text)).html(); }

            var table = $('#suppliersTable').DataTable({
                processing: true, serverSide: true, ajax: @json(route('suppliers.index')),
                columns: [
                    { data: 'name', name: 'name', render: function (d) { return '<span class="fw-semibold">' + escapeHtml(d) + '</span>'; } },
                    { data: 'phone', name: 'phone', render: function (d) { return '<span dir="ltr">' + escapeHtml(d) + '</span>'; } },
                    { data: 'contact_person', name: 'contact_person', render: function (d) { return '<span class="small">' + escapeHtml(d) + '</span>'; } },
                    { data: 'balance', name: 'balance', orderable: false, searchable: false, render: function (d) { return '<span class="fw-bold text-brand-blue">' + escapeHtml(d) + ' ' + escapeHtml(currency) + '</span>'; } },
                    { data: 'is_active', name: 'is_active', searchable: false, render: function (d) { return d ? '<span class="badge-lab-green">' + escapeHtml(@json(__('ui.users.active'))) + '</span>' : '<span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-semibold">' + escapeHtml(@json(__('ui.users.inactive'))) + '</span>'; } },
                    {
                        data: 'id', orderable: false, searchable: false, className: 'text-end',
                        render: function (d, t, row) {
                            var html = '<div class="d-inline-flex gap-1">';
                            html += '<a href="' + escapeHtml(row.show_url) + '" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-eye"></i></a>';
                            if (canEdit) html += '<a href="' + escapeHtml(row.edit_url) + '" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square"></i></a>';
                            if (canDelete) html += '<button type="button" class="btn btn-sm btn-outline-danger rounded-3 js-delete-supplier" data-url="' + escapeHtml(row.destroy_url) + '"><i class="fa-solid fa-trash-can"></i></button>';
                            return html + '</div>';
                        }
                    }
                ],
                language: {
                    search: '', searchPlaceholder: @json(__('ui.suppliers.search_placeholder')),
                    lengthMenu: @json(__('ui.datatables.length_menu')), info: @json(__('ui.datatables.info')),
                    infoEmpty: @json(__('ui.datatables.info_empty')), emptyTable: @json(__('ui.suppliers.empty_table')),
                    zeroRecords: @json(__('ui.suppliers.empty_table')), loadingRecords: @json(__('ui.datatables.loading')),
                    processing: @json(__('ui.datatables.loading')), paginate: { previous: @json(__('ui.datatables.previous')), next: @json(__('ui.datatables.next')) }
                }
            });

            $('#suppliersTable').on('click', '.js-delete-supplier', function () { pendingDeleteUrl = $(this).data('url'); if (deleteModal) deleteModal.show(); });
            $('#confirmDeleteSupplierBtn').on('click', function () {
                if (!pendingDeleteUrl) return;
                var $btn = $(this).prop('disabled', true);
                fetch(pendingDeleteUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { if (!r.ok) throw new Error('Failed'); return r.json(); })
                    .then(function (d) { if (deleteModal) deleteModal.hide(); pendingDeleteUrl = null; if (typeof toastr !== 'undefined') toastr.success(d.message); table.ajax.reload(null, false); })
                    .catch(function () { if (typeof toastr !== 'undefined') toastr.error(@json(__('ui.datatables.action_error'))); })
                    .finally(function () { $btn.prop('disabled', false); });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('suppliers', function () { table.ajax.reload(null, false); });
            }
        });
    </script>
@endpush
