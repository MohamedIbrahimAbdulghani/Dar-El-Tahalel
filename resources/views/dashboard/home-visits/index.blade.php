@extends('layouts.dashboard')

@section('title', __('ui.home_visits.title'))
@section('page_title', __('ui.home_visits.title'))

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
            <h2 class="h5 fw-bold mb-1">{{ __('ui.home_visits.title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.home_visits.subtitle') }}</p>
        </div>
        @can('home-visits.create')
            <a href="{{ route('home-visits.create') }}" class="btn btn-lab-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i>
                {{ __('ui.home_visits.create_button') }}
            </a>
        @endcan
    </div>
</div>

{{-- Filters --}}
<div class="lab-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterStatus" class="form-label small fw-semibold">{{ __('ui.home_visits.filter_status') }}</label>
            <select id="filterStatus" class="form-select">
                <option value="">{{ __('ui.home_visits.all_statuses') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}">{{ __('ui.components.statuses.' . $status->value) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterDate" class="form-label small fw-semibold">{{ __('ui.home_visits.filter_date') }}</label>
            <input type="date" id="filterDate" class="form-control">
        </div>
        <div class="col-md-4 col-lg-3">
            <button type="button" id="resetFiltersBtn" class="btn btn-lab-outline btn-sm">
                <i class="fa-solid fa-rotate-left me-1"></i>
                {{ __('ui.home_visits.reset_filters') }}
            </button>
        </div>
    </div>
</div>

{{-- DataTable --}}
<div class="lab-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="homeVisitsTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.home_visits.customer') }}</th>
                    <th>{{ __('ui.home_visits.address') }}</th>
                    <th>{{ __('ui.home_visits.scheduled_at') }}</th>
                    <th>{{ __('ui.home_visits.staff') }}</th>
                    <th>{{ __('ui.home_visits.total_price') }}</th>
                    <th>{{ __('ui.home_visits.status') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteBookingModal" tabindex="-1" aria-labelledby="deleteBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteBookingModalLabel">{{ __('ui.home_visits.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.home_visits.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.home_visits.delete_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.home_visits.cancel') }}
                </button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteBookingBtn">
                    <i class="fa-solid fa-trash-can me-1"></i>
                    {{ __('ui.home_visits.confirm_delete') }}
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
            var deleteModalEl = document.getElementById('deleteBookingModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;
            var canEdit = @json(auth()->user()?->can('home-visits.edit') ?? false);
            var canDelete = @json(auth()->user()?->can('home-visits.delete') ?? false);
            var currency = @json(__('ui.public.currency'));

            function escapeHtml(text) {
                return $('<div>').text(text == null ? '' : String(text)).html();
            }

            function statusBadge(statusValue, statusLabel) {
                var badgeClass = 'badge-lab-neutral';
                if (statusValue === 'pending') {
                    badgeClass = 'badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill fw-semibold';
                } else if (statusValue === 'confirmed') {
                    badgeClass = 'badge-lab-blue';
                } else if (statusValue === 'completed') {
                    badgeClass = 'badge-lab-green';
                } else if (statusValue === 'cancelled') {
                    badgeClass = 'badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-semibold';
                }
                return '<span class="' + badgeClass + '">' + escapeHtml(statusLabel) + '</span>';
            }

            var table = $('#homeVisitsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('home-visits.index')),
                    type: 'GET',
                    data: function (d) {
                        d.status = $('#filterStatus').val();
                        d.date = $('#filterDate').val();
                    }
                },
                order: [[2, 'desc']],
                columns: [
                    {
                        data: 'customer_name',
                        name: 'customer_name',
                        orderable: false,
                        render: function (data, type, row) {
                            return '<div class="fw-semibold">' + escapeHtml(data) + '</div>' +
                                '<small class="text-muted-brand" dir="ltr">' + escapeHtml(row.customer_phone) + '</small>';
                        }
                    },
                    {
                        data: 'address',
                        name: 'address',
                        render: function (data) {
                            return '<span class="small">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'scheduled_at',
                        name: 'scheduled_at',
                        render: function (data) {
                            return '<span class="small" dir="ltr">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'staff_name',
                        name: 'staff_name',
                        orderable: false,
                        render: function (data) {
                            return '<span class="small">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'total_price',
                        name: 'total_price',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            return '<span class="fw-semibold">' + escapeHtml(data) + ' ' + escapeHtml(currency) + '</span>' +
                                '<div class="small text-muted-brand">' + escapeHtml(row.services_count) + ' ' + escapeHtml(@json(__('ui.home_visits.tests_count_label'))) + '</div>';
                        }
                    },
                    {
                        data: 'status_value',
                        name: 'status',
                        searchable: false,
                        render: function (data, type, row) {
                            return statusBadge(data, row.status_label);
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
                            html += '<i class="fa-solid fa-eye"></i></a>';

                            if (canEdit) {
                                html += '<a href="' + escapeHtml(row.edit_url) + '" class="btn btn-sm btn-lab-secondary" title="' + escapeHtml(@json(__('ui.crud.edit'))) + '">';
                                html += '<i class="fa-solid fa-pen-to-square"></i></a>';
                            }

                            if (canDelete) {
                                html += '<button type="button" class="btn btn-sm btn-outline-danger rounded-3 js-delete-booking" data-url="' + escapeHtml(row.destroy_url) + '" title="' + escapeHtml(@json(__('ui.home_visits.delete'))) + '">';
                                html += '<i class="fa-solid fa-trash-can"></i></button>';
                            }

                            html += '</div>';
                            return html;
                        }
                    }
                ],
                language: {
                    search: '',
                    searchPlaceholder: @json(__('ui.home_visits.search_placeholder')),
                    lengthMenu: @json(__('ui.home_visits.length_menu')),
                    info: @json(__('ui.home_visits.info')),
                    infoEmpty: @json(__('ui.home_visits.info_empty')),
                    emptyTable: @json(__('ui.home_visits.empty_table')),
                    zeroRecords: @json(__('ui.home_visits.empty_table')),
                    loadingRecords: @json(__('ui.home_visits.loading')),
                    processing: @json(__('ui.home_visits.loading')),
                    paginate: {
                        previous: @json(__('ui.home_visits.previous')),
                        next: @json(__('ui.home_visits.next'))
                    }
                }
            });

            $('#filterStatus, #filterDate').on('change', function () {
                table.ajax.reload();
            });

            $('#resetFiltersBtn').on('click', function () {
                $('#filterStatus').val('');
                $('#filterDate').val('');
                table.search('').ajax.reload();
            });

            $('#homeVisitsTable').on('click', '.js-delete-booking', function () {
                pendingDeleteUrl = $(this).data('url');
                if (deleteModal) {
                    deleteModal.show();
                }
            });

            $('#confirmDeleteBookingBtn').on('click', function () {
                if (!pendingDeleteUrl) {
                    return;
                }

                var $btn = $(this);
                $btn.prop('disabled', true);

                fetch(pendingDeleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Request failed');
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (deleteModal) {
                        deleteModal.hide();
                    }
                    pendingDeleteUrl = null;
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.message);
                    }
                    table.ajax.reload(null, false);
                })
                .catch(function () {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(@json(__('ui.home_visits.action_error')));
                    }
                })
                .finally(function () {
                    $btn.prop('disabled', false);
                });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('home_visits', function () {
                    table.ajax.reload(null, false);
                });
            }
        });
    </script>
@endpush
