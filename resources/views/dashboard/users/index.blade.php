@extends('layouts.dashboard')

@section('title', __('ui.users.title'))
@section('page_title', __('ui.users.title'))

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
            <h2 class="h5 fw-bold mb-1">{{ __('ui.users.title') }}</h2>
            <p class="text-muted-brand small mb-0">{{ __('ui.users.subtitle') }}</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-lab-primary btn-sm">
            <i class="fa-solid fa-user-plus me-1"></i>
            {{ __('ui.users.create_button') }}
        </a>
    </div>
</div>

{{-- Filters --}}
<div class="lab-card p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterRole" class="form-label small fw-semibold">{{ __('ui.users.filter_role') }}</label>
            <select id="filterRole" class="form-select">
                <option value="">{{ __('ui.users.all_roles') }}</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}">{{ __('ui.users.roles.' . $role->value) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <label for="filterStatus" class="form-label small fw-semibold">{{ __('ui.users.filter_status') }}</label>
            <select id="filterStatus" class="form-select">
                <option value="">{{ __('ui.users.all_statuses') }}</option>
                <option value="active">{{ __('ui.users.active') }}</option>
                <option value="inactive">{{ __('ui.users.inactive') }}</option>
            </select>
        </div>
        <div class="col-md-4 col-lg-3">
            <button type="button" id="resetFiltersBtn" class="btn btn-lab-outline btn-sm">
                <i class="fa-solid fa-rotate-left me-1"></i>
                {{ __('ui.users.reset_filters') }}
            </button>
        </div>
    </div>
</div>

{{-- DataTable --}}
<div class="lab-card p-3 p-md-4">
    <div class="table-responsive">
        <table id="usersTable" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>{{ __('ui.users.name') }}</th>
                    <th>{{ __('ui.users.phone') }}</th>
                    <th>{{ __('ui.users.email') }}</th>
                    <th>{{ __('ui.users.role') }}</th>
                    <th>{{ __('ui.users.status') }}</th>
                    <th>{{ __('ui.users.created_at') }}</th>
                    <th class="text-end">{{ __('ui.components.tables.actions') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteUserModalLabel">{{ __('ui.users.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('ui.users.cancel') }}"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{ __('ui.users.delete_confirm_body') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-lab-outline" data-bs-dismiss="modal">
                    {{ __('ui.users.cancel') }}
                </button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" id="confirmDeleteUserBtn">
                    <i class="fa-solid fa-trash-can me-1"></i>
                    {{ __('ui.users.confirm_delete') }}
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
            var deleteModalEl = document.getElementById('deleteUserModal');
            var deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;

            function escapeHtml(text) {
                return $('<div>').text(text == null ? '' : String(text)).html();
            }

            var table = $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('users.index')),
                    type: 'GET',
                    data: function (d) {
                        d.role = $('#filterRole').val();
                        d.status = $('#filterStatus').val();
                    }
                },
                order: [[5, 'desc']],
                columns: [
                    {
                        data: 'name',
                        name: 'name',
                        render: function (data, type, row) {
                            var badge = row.is_self
                                ? ' <span class="badge-lab-neutral ms-1">' + escapeHtml(@json(__('ui.users.you'))) + '</span>'
                                : '';
                            return '<span class="fw-semibold">' + escapeHtml(data) + '</span>' + badge;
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
                            return '<span class="small">' + escapeHtml(data) + '</span>';
                        }
                    },
                    {
                        data: 'role_value',
                        name: 'role_value',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            var cls = data === 'owner' ? 'badge-lab-blue' : (data === 'accountant' ? 'badge-lab-green' : 'badge-lab-neutral');
                            return '<span class="' + cls + '">' + escapeHtml(row.role_label) + '</span>';
                        }
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        searchable: false,
                        render: function (data) {
                            if (data) {
                                return '<span class="badge-lab-green">' + escapeHtml(@json(__('ui.users.active'))) + '</span>';
                            }
                            return '<span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill fw-semibold">' + escapeHtml(@json(__('ui.users.inactive'))) + '</span>';
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function (data) {
                            return '<span class="small text-muted-brand" dir="ltr">' + escapeHtml(data) + '</span>';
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

                            html += '<a href="' + escapeHtml(row.edit_url) + '" class="btn btn-sm btn-lab-secondary" title="' + escapeHtml(@json(__('ui.crud.edit'))) + '">';
                            html += '<i class="fa-solid fa-pen-to-square"></i></a>';

                            if (!row.is_self) {
                                var toggleTitle = row.is_active ? @json(__('ui.users.deactivate')) : @json(__('ui.users.activate'));
                                var toggleIcon = row.is_active ? 'fa-user-slash' : 'fa-user-check';
                                html += '<button type="button" class="btn btn-sm btn-lab-outline js-toggle-active" data-url="' + escapeHtml(row.toggle_url) + '" title="' + escapeHtml(toggleTitle) + '">';
                                html += '<i class="fa-solid ' + toggleIcon + '"></i></button>';

                                html += '<button type="button" class="btn btn-sm btn-outline-danger rounded-3 js-delete-user" data-url="' + escapeHtml(row.destroy_url) + '" title="' + escapeHtml(@json(__('ui.users.delete'))) + '">';
                                html += '<i class="fa-solid fa-trash-can"></i></button>';
                            }

                            html += '</div>';
                            return html;
                        }
                    }
                ],
                language: {
                    search: '',
                    searchPlaceholder: @json(__('ui.users.search_placeholder')),
                    lengthMenu: @json(__('ui.users.length_menu')),
                    info: @json(__('ui.users.info')),
                    infoEmpty: @json(__('ui.users.info_empty')),
                    emptyTable: @json(__('ui.users.empty_table')),
                    zeroRecords: @json(__('ui.users.empty_table')),
                    loadingRecords: @json(__('ui.users.loading')),
                    processing: @json(__('ui.users.loading')),
                    paginate: {
                        previous: @json(__('ui.users.previous')),
                        next: @json(__('ui.users.next'))
                    }
                }
            });

            $('#filterRole, #filterStatus').on('change', function () {
                table.ajax.reload();
            });

            $('#resetFiltersBtn').on('click', function () {
                $('#filterRole').val('');
                $('#filterStatus').val('');
                table.search('').ajax.reload();
            });

            $('#usersTable').on('click', '.js-toggle-active', function () {
                var $btn = $(this);
                var url = $btn.data('url');
                $btn.prop('disabled', true);

                fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(function (response) {
                    return response.json().then(function (data) {
                        if (!response.ok) {
                            throw new Error(data.message || 'Request failed');
                        }
                        return data;
                    });
                })
                .then(function (data) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.message);
                    }
                    table.ajax.reload(null, false);
                })
                .catch(function (err) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(err.message || @json(__('ui.users.action_error')));
                    }
                })
                .finally(function () {
                    $btn.prop('disabled', false);
                });
            });

            $('#usersTable').on('click', '.js-delete-user', function () {
                pendingDeleteUrl = $(this).data('url');
                if (deleteModal) {
                    deleteModal.show();
                }
            });

            $('#confirmDeleteUserBtn').on('click', function () {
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
                    return response.json().then(function (data) {
                        if (!response.ok) {
                            throw new Error(data.message || 'Request failed');
                        }
                        return data;
                    });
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
                .catch(function (err) {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(err.message || @json(__('ui.users.action_error')));
                    }
                })
                .finally(function () {
                    $btn.prop('disabled', false);
                });
            });

            if (window.DarElTahalelPulse) {
                window.DarElTahalelPulse.register('users', function () {
                    table.ajax.reload(null, false);
                });
            }
        });
    </script>
@endpush
