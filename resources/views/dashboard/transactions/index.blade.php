@extends('layouts.dashboard')

@section('title', __('ui.transactions.title'))
@section('page_title', __('ui.transactions.title'))

@push('styles')
    <link href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    @if (! (session('success') || session('error') || session('warning')))
        <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    @endif
@endpush

@section('content')
@php $currency = __('ui.public.currency'); @endphp
<div class="lab-card lab-card-dome mb-4">
    <div class="lab-dome-bar"></div>
    <div class="p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ __('ui.transactions.title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.transactions.subtitle') }}</p>
        </div>
        @can('transactions.create')
            <a href="{{ route('transactions.create') }}" class="btn btn-lab-primary btn-sm"><i class="fa-solid fa-plus me-1"></i>{{ __('ui.transactions.create_button') }}</a>
        @endcan
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="lab-card p-3 p-md-4 h-100">
            <div class="small text-muted-brand mb-1">{{ __('ui.transactions.total_income') }}</div>
            <div class="h4 fw-bold text-brand-green mb-0">{{ number_format((float) ($summary['income'] ?? 0), 2) }} <small class="fs-6 fw-normal">{{ $currency }}</small></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="lab-card p-3 p-md-4 h-100">
            <div class="small text-muted-brand mb-1">{{ __('ui.transactions.total_expense') }}</div>
            <div class="h4 fw-bold text-danger mb-0">{{ number_format((float) ($summary['expense'] ?? 0), 2) }} <small class="fs-6 fw-normal">{{ $currency }}</small></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="lab-card p-3 p-md-4 h-100">
            <div class="small text-muted-brand mb-1">{{ __('ui.transactions.net_balance') }}</div>
            <div class="h4 fw-bold {{ ($summary['net'] ?? 0) >= 0 ? 'text-brand-blue' : 'text-danger' }} mb-0">{{ number_format((float) ($summary['net'] ?? 0), 2) }} <small class="fs-6 fw-normal">{{ $currency }}</small></div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="lab-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterType" class="form-label small fw-semibold">{{ __('ui.transactions.type') }}</label>
            <select id="filterType" class="form-select">
                <option value="">{{ __('ui.notifications.filter_all') }}</option>
                @foreach ($types as $t)
                    <option value="{{ $t->value }}">{{ __('ui.transactions.types.' . $t->value) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterDate" class="form-label small fw-semibold">{{ __('ui.transactions.transaction_date') }}</label>
            <input type="date" id="filterDate" class="form-control">
        </div>
        <div class="col-md-4 col-lg-3">
            <button type="button" id="resetFiltersBtn" class="btn btn-lab-outline btn-sm"><i class="fa-solid fa-rotate-left me-1"></i>{{ __('ui.crud.reset') }}</button>
        </div>
    </div>
</div>

<div class="lab-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="transactionsTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.transactions.transaction_date') }}</th>
                    <th>{{ __('ui.transactions.type') }}</th>
                    <th>{{ __('ui.transactions.category') }}</th>
                    <th>{{ __('ui.transactions.amount') }}</th>
                    <th>{{ __('ui.transactions.payment_method') }}</th>
                    <th>{{ __('ui.transactions.party') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="deleteTxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">{{ __('ui.transactions.delete_confirm_title') }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><p class="mb-0">{{ __('ui.transactions.delete_confirm_body') }}</p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">{{ __('ui.crud.cancel') }}</button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteTxBtn"><i class="fa-solid fa-trash-can me-1"></i>{{ __('ui.crud.delete') }}</button>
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
            var deleteModalEl = document.getElementById('deleteTxModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;
            var canEdit = @json(auth()->user()?->can('transactions.edit') ?? false);
            var canDelete = @json(auth()->user()?->can('transactions.delete') ?? false);
            var currency = @json(__('ui.public.currency'));

            function escapeHtml(text) { return $('<div>').text(text == null ? '' : String(text)).html(); }

            var table = $('#transactionsTable').DataTable({
                processing: true, serverSide: true,
                ajax: { url: @json(route('transactions.index')), data: function (d) { d.type = $('#filterType').val(); d.date = $('#filterDate').val(); } },
                order: [[0, 'desc']],
                columns: [
                    { data: 'transaction_date', name: 'transaction_date', render: function (d) { return '<span class="small" dir="ltr">' + escapeHtml(d) + '</span>'; } },
                    {
                        data: 'type_value', name: 'type', searchable: false,
                        render: function (d, t, r) {
                            var cls = d === 'income' ? 'badge-lab-green' : 'bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-semibold';
                            return '<span class="' + cls + '">' + escapeHtml(r.type_label) + '</span>';
                        }
                    },
                    { data: 'category', name: 'category', render: function (d) { return '<span class="badge-lab-neutral">' + escapeHtml(d) + '</span>'; } },
                    {
                        data: 'amount', name: 'amount',
                        render: function (d, t, r) {
                            var cls = r.type_value === 'income' ? 'text-brand-green' : 'text-danger';
                            return '<span class="fw-bold ' + cls + '">' + escapeHtml(d) + ' ' + escapeHtml(currency) + '</span>';
                        }
                    },
                    { data: 'payment_method', name: 'payment_method', render: function (d) { return '<span class="small">' + escapeHtml(d) + '</span>'; } },
                    { data: 'party_name', name: 'party_name', orderable: false, searchable: false, render: function (d) { return '<span class="small">' + escapeHtml(d) + '</span>'; } },
                    {
                        data: 'id', orderable: false, searchable: false, className: 'text-end',
                        render: function (d, t, row) {
                            var html = '<div class="d-inline-flex gap-1">';
                            html += '<a href="' + escapeHtml(row.show_url) + '" class="btn btn-sm btn-lab-outline"><i class="fa-solid fa-eye"></i></a>';
                            if (canEdit) html += '<a href="' + escapeHtml(row.edit_url) + '" class="btn btn-sm btn-lab-secondary"><i class="fa-solid fa-pen-to-square"></i></a>';
                            if (canDelete) html += '<button type="button" class="btn btn-sm btn-outline-danger rounded-3 js-delete-tx" data-url="' + escapeHtml(row.destroy_url) + '"><i class="fa-solid fa-trash-can"></i></button>';
                            return html + '</div>';
                        }
                    }
                ],
                language: {
                    search: '', searchPlaceholder: @json(__('ui.transactions.search_placeholder')),
                    lengthMenu: @json(__('ui.datatables.length_menu')), info: @json(__('ui.datatables.info')),
                    infoEmpty: @json(__('ui.datatables.info_empty')), emptyTable: @json(__('ui.transactions.empty_table')),
                    zeroRecords: @json(__('ui.transactions.empty_table')), loadingRecords: @json(__('ui.datatables.loading')),
                    processing: @json(__('ui.datatables.loading')), paginate: { previous: @json(__('ui.datatables.previous')), next: @json(__('ui.datatables.next')) }
                }
            });

            $('#filterType, #filterDate').on('change', function () { table.ajax.reload(); });
            $('#resetFiltersBtn').on('click', function () { $('#filterType').val(''); $('#filterDate').val(''); table.search('').ajax.reload(); });
            $('#transactionsTable').on('click', '.js-delete-tx', function () { pendingDeleteUrl = $(this).data('url'); if (deleteModal) deleteModal.show(); });
            $('#confirmDeleteTxBtn').on('click', function () {
                if (!pendingDeleteUrl) return;
                var $btn = $(this).prop('disabled', true);
                fetch(pendingDeleteUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { if (!r.ok) throw new Error('Failed'); return r.json(); })
                    .then(function (d) { if (deleteModal) deleteModal.hide(); pendingDeleteUrl = null; if (typeof toastr !== 'undefined') toastr.success(d.message); table.ajax.reload(null, false); })
                    .catch(function () { if (typeof toastr !== 'undefined') toastr.error(@json(__('ui.datatables.action_error'))); })
                    .finally(function () { $btn.prop('disabled', false); });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('transactions', function () { table.ajax.reload(null, false); });
            }
        });
    </script>
@endpush
