@extends('layouts.dashboard')

@section('title', __('ui.services.title'))
@section('page_title', __('ui.services.title'))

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
            <h2 class="h5 fw-bold mb-1">{{ __('ui.services.title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.services.subtitle') }}</p>
        </div>
        @can('services.create')
            <a href="{{ route('services.create') }}" class="btn btn-lab-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i>{{ __('ui.services.create_button') }}
            </a>
        @endcan
    </div>
</div>

<div class="lab-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterCategory" class="form-label small fw-semibold">{{ __('ui.services.category') }}</label>
            <select id="filterCategory" class="form-select">
                <option value="">{{ __('ui.services.all_categories') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterStatus" class="form-label small fw-semibold">{{ __('ui.services.status') }}</label>
            <select id="filterStatus" class="form-select">
                <option value="">{{ __('ui.services.all_statuses') }}</option>
                <option value="active">{{ __('ui.users.active') }}</option>
                <option value="inactive">{{ __('ui.users.inactive') }}</option>
            </select>
        </div>
        <div class="col-md-4 col-lg-3">
            <button type="button" id="resetFiltersBtn" class="btn btn-lab-outline btn-sm">
                <i class="fa-solid fa-rotate-left me-1"></i>{{ __('ui.crud.reset') }}
            </button>
        </div>
    </div>
</div>

<div class="lab-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="servicesTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.services.code') }}</th>
                    <th>{{ __('ui.services.name_ar') }}</th>
                    <th>{{ __('ui.services.name_en') }}</th>
                    <th>{{ __('ui.services.category') }}</th>
                    <th>{{ __('ui.services.price') }}</th>
                    <th>{{ __('ui.services.status') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="deleteServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">{{ __('ui.services.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"><p class="mb-0">{{ __('ui.services.delete_confirm_body') }}</p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">{{ __('ui.crud.cancel') }}</button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteServiceBtn"><i class="fa-solid fa-trash-can me-1"></i>{{ __('ui.crud.delete') }}</button>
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
            var deleteModalEl = document.getElementById('deleteServiceModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;
            var canEdit = @json(auth()->user()?->can('services.edit') ?? false);
            var canDelete = @json(auth()->user()?->can('services.delete') ?? false);
            var currency = @json(__('ui.public.currency'));

            function escapeHtml(text) { return $('<div>').text(text == null ? '' : String(text)).html(); }

            var table = $('#servicesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('services.index')),
                    data: function (d) { d.category = $('#filterCategory').val(); d.status = $('#filterStatus').val(); }
                },
                columns: [
                    { data: 'code', name: 'code', render: function (d) { return '<span class="small text-muted-brand" dir="ltr">' + escapeHtml(d) + '</span>'; } },
                    { data: 'name_ar', name: 'name_ar', render: function (d) { return '<span class="fw-semibold">' + escapeHtml(d) + '</span>'; } },
                    { data: 'name_en', name: 'name_en', render: function (d) { return '<span class="small">' + escapeHtml(d) + '</span>'; } },
                    { data: 'category', name: 'category', render: function (d) { return '<span class="badge-lab-neutral">' + escapeHtml(d) + '</span>'; } },
                    { data: 'price', name: 'price', render: function (d) { return '<span class="fw-semibold text-brand-green">' + escapeHtml(d) + ' ' + escapeHtml(currency) + '</span>'; } },
                    {
                        data: 'is_active', name: 'is_active', searchable: false,
                        render: function (d) {
                            return d ? '<span class="badge-lab-green">' + escapeHtml(@json(__('ui.users.active'))) + '</span>' : '<span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-semibold">' + escapeHtml(@json(__('ui.users.inactive'))) + '</span>';
                        }
                    },
                    {
                        data: 'id', orderable: false, searchable: false, className: 'text-end',
                        render: function (d, t, row) {
                            var html = '<div class="d-inline-flex gap-1">';
                            html += '<a href="' + escapeHtml(row.show_url) + '" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-eye"></i></a>';
                            if (canEdit) html += '<a href="' + escapeHtml(row.edit_url) + '" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square"></i></a>';
                            if (canDelete) html += '<button type="button" class="btn btn-sm btn-outline-danger rounded-3 js-delete-service" data-url="' + escapeHtml(row.destroy_url) + '"><i class="fa-solid fa-trash-can"></i></button>';
                            return html + '</div>';
                        }
                    }
                ],
                language: {
                    search: '', searchPlaceholder: @json(__('ui.services.search_placeholder')),
                    lengthMenu: @json(__('ui.datatables.length_menu')), info: @json(__('ui.datatables.info')),
                    infoEmpty: @json(__('ui.datatables.info_empty')), emptyTable: @json(__('ui.services.empty_table')),
                    zeroRecords: @json(__('ui.services.empty_table')), loadingRecords: @json(__('ui.datatables.loading')),
                    processing: @json(__('ui.datatables.loading')), paginate: { previous: @json(__('ui.datatables.previous')), next: @json(__('ui.datatables.next')) }
                }
            });

            $('#filterCategory, #filterStatus').on('change', function () { table.ajax.reload(); });
            $('#resetFiltersBtn').on('click', function () { $('#filterCategory').val(''); $('#filterStatus').val(''); table.search('').ajax.reload(); });

            $('#servicesTable').on('click', '.js-delete-service', function () { pendingDeleteUrl = $(this).data('url'); if (deleteModal) deleteModal.show(); });
            $('#confirmDeleteServiceBtn').on('click', function () {
                if (!pendingDeleteUrl) return;
                var $btn = $(this).prop('disabled', true);
                fetch(pendingDeleteUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { if (!r.ok) throw new Error('Failed'); return r.json(); })
                    .then(function (d) { if (deleteModal) deleteModal.hide(); pendingDeleteUrl = null; if (typeof toastr !== 'undefined') toastr.success(d.message); table.ajax.reload(null, false); })
                    .catch(function () { if (typeof toastr !== 'undefined') toastr.error(@json(__('ui.datatables.action_error'))); })
                    .finally(function () { $btn.prop('disabled', false); });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('services', function () { table.ajax.reload(null, false); });
            }
        });
    </script>
@endpush
