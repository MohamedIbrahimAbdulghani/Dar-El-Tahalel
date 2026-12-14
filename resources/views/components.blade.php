@extends('layouts.public')

@section('title', __('ui.components.title'))

@push('styles')
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/toastr/toastr.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container py-5">
    <div class="mb-5" data-aos="fade-up">
        <span class="badge-lab-blue mb-2 d-inline-block">
            <i class="fa-solid fa-flask me-1"></i>
            {{ __('ui.brand.name') }} — {{ __('ui.brand.english_name') }}
        </span>
        <h1 class="display-6 fw-bold mb-2">{{ __('ui.components.title') }}</h1>
        <p class="text-muted-brand mb-0">{{ __('ui.components.subtitle') }}</p>
    </div>

    {{-- 1. Color Palette --}}
    <section class="mb-5" data-aos="fade-up">
        <h2 class="h4 fw-bold mb-3">{{ __('ui.components.palette_title') }}</h2>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="lab-card p-3 h-100">
                    <div class="rounded-3 mb-2" style="height: 64px; background-color: #0175C8;"></div>
                    <div class="fw-bold">#0175C8</div>
                    <small class="text-muted-brand">{{ __('ui.components.colors.blue') }}</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="lab-card p-3 h-100">
                    <div class="rounded-3 mb-2" style="height: 64px; background-color: #64B437;"></div>
                    <div class="fw-bold">#64B437</div>
                    <small class="text-muted-brand">{{ __('ui.components.colors.green') }}</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="lab-card p-3 h-100">
                    <div class="rounded-3 mb-2" style="height: 64px; background-color: #404145;"></div>
                    <div class="fw-bold">#404145</div>
                    <small class="text-muted-brand">{{ __('ui.components.colors.ink') }}</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="lab-card p-3 h-100">
                    <div class="rounded-3 mb-2 border" style="height: 64px; background-color: #FFFFFF;"></div>
                    <div class="fw-bold">#FFFFFF</div>
                    <small class="text-muted-brand">{{ __('ui.components.colors.white') }}</small>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Buttons --}}
    <section class="mb-5" data-aos="fade-up">
        <h2 class="h4 fw-bold mb-3">{{ __('ui.components.buttons_title') }}</h2>
        <div class="lab-card p-4 d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-lab-primary">
                <i class="fa-solid fa-check me-1"></i>
                {{ __('ui.components.buttons.primary') }}
            </button>
            <button type="button" class="btn btn-lab-secondary">
                <i class="fa-solid fa-house-medical me-1"></i>
                {{ __('ui.components.buttons.secondary') }}
            </button>
            <button type="button" class="btn btn-lab-outline">
                {{ __('ui.components.buttons.outline') }}
            </button>
            <button type="button" class="btn btn-danger rounded-3">
                <i class="fa-solid fa-trash me-1"></i>
                {{ __('ui.components.buttons.danger') }}
            </button>
            <button type="button" class="btn btn-lab-primary" disabled>
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                {{ __('ui.components.buttons.loading') }}
            </button>
            <button type="button" class="btn btn-secondary rounded-3" disabled>
                {{ __('ui.components.buttons.disabled') }}
            </button>
        </div>
    </section>

    {{-- 3. Cards --}}
    <section class="mb-5" data-aos="fade-up">
        <h2 class="h4 fw-bold mb-3">{{ __('ui.components.cards_title') }}</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="lab-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="text-muted-brand fw-semibold">{{ __('ui.components.cards.kpi_label') }}</span>
                        <span class="btn-icon-surface text-brand-blue">
                            <i class="fa-solid fa-house-medical"></i>
                        </span>
                    </div>
                    <div class="display-6 fw-bold mb-2">{{ __('ui.components.cards.kpi_value') }}</div>
                    <span class="badge-lab-green">
                        <i class="fa-solid fa-arrow-trend-up me-1"></i>
                        {{ __('ui.components.cards.kpi_trend') }}
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="lab-card lab-card-dome h-100 d-flex flex-column">
                    <div class="lab-dome-bar"></div>
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="fa-solid fa-vial text-brand-green"></i>
                            <h3 class="h5 fw-bold mb-0">{{ __('ui.components.cards.medical_title') }}</h3>
                        </div>
                        <p class="text-muted-brand small flex-grow-1">{{ __('ui.components.cards.medical_desc') }}</p>
                        <button type="button" class="btn btn-lab-primary btn-sm align-self-start">
                            {{ __('ui.components.cards.book_now') }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="lab-card p-4 h-100 text-center d-flex flex-column justify-content-center align-items-center">
                    <div class="btn-icon-surface mb-3" style="width: 3.2rem; height: 3.2rem;">
                        <i class="fa-solid fa-folder-open fs-5 text-muted-brand"></i>
                    </div>
                    <h3 class="h6 fw-bold mb-1">{{ __('ui.components.cards.empty_title') }}</h3>
                    <p class="text-muted-brand small mb-0">{{ __('ui.components.cards.empty_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Forms & Validation States --}}
    <section class="mb-5" data-aos="fade-up">
        <h2 class="h4 fw-bold mb-3">{{ __('ui.components.forms_title') }}</h2>
        <div class="lab-card p-4">
            <form class="row g-3" onsubmit="return false;">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('ui.components.forms.full_name') }}</label>
                    <input type="text" class="form-control" placeholder="{{ __('ui.components.forms.full_name_placeholder') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('ui.components.forms.phone') }}</label>
                    <input type="text" class="form-control is-valid" value="01090696933" placeholder="{{ __('ui.components.forms.phone_placeholder') }}">
                    <div class="valid-feedback">{{ __('ui.components.forms.phone_valid') }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('ui.components.forms.email') }}</label>
                    <input type="email" class="form-control is-invalid" value="invalid-email">
                    <div class="invalid-feedback">{{ __('ui.components.forms.email_invalid') }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('ui.components.forms.category') }}</label>
                    <select class="form-select">
                        <option>{{ __('ui.components.forms.category_hematology') }}</option>
                        <option>{{ __('ui.components.forms.category_biochemistry') }}</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">{{ __('ui.components.forms.notes') }}</label>
                    <textarea class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="activeServiceSwitch" checked>
                        <label class="form-check-label" for="activeServiceSwitch">{{ __('ui.components.forms.active_switch') }}</label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-lab-primary">{{ __('ui.components.forms.submit') }}</button>
                </div>
            </form>
        </div>
    </section>

    {{-- 5. Responsive DataTable --}}
    <section class="mb-5" data-aos="fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 fw-bold mb-0">{{ __('ui.components.tables_title') }}</h2>
            <select id="demoStatusFilter" class="form-select form-select-sm w-auto">
                <option value="">{{ __('ui.components.tables.filter_all') }}</option>
                <option value="{{ __('ui.components.statuses.confirmed') }}">{{ __('ui.components.statuses.confirmed') }}</option>
                <option value="{{ __('ui.components.statuses.pending') }}">{{ __('ui.components.statuses.pending') }}</option>
                <option value="{{ __('ui.components.statuses.completed') }}">{{ __('ui.components.statuses.completed') }}</option>
            </select>
        </div>
        <div class="lab-card p-3">
            <div class="table-responsive">
                <table id="demoComponentsTable" class="table table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>{{ __('ui.components.tables.patient') }}</th>
                            <th>{{ __('ui.components.tables.test') }}</th>
                            <th>{{ __('ui.components.tables.date') }}</th>
                            <th>{{ __('ui.components.tables.status') }}</th>
                            <th>{{ __('ui.components.tables.amount') }}</th>
                            <th>{{ __('ui.components.tables.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold">أحمد محمود</td>
                            <td>CBC</td>
                            <td>2026-12-15 10:00</td>
                            <td><span class="badge-lab-blue">{{ __('ui.components.statuses.confirmed') }}</span></td>
                            <td>150.00</td>
                            <td><button type="button" class="btn btn-sm btn-lab-outline">{{ __('ui.components.tables.view') }}</button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">سارة إبراهيم</td>
                            <td>HbA1c</td>
                            <td>2026-12-15 11:30</td>
                            <td><span class="badge-lab-neutral">{{ __('ui.components.statuses.pending') }}</span></td>
                            <td>220.00</td>
                            <td><button type="button" class="btn btn-sm btn-lab-outline">{{ __('ui.components.tables.view') }}</button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">محمد علي</td>
                            <td>Lipid Profile</td>
                            <td>2026-12-14 09:00</td>
                            <td><span class="badge-lab-green">{{ __('ui.components.statuses.completed') }}</span></td>
                            <td>310.00</td>
                            <td><button type="button" class="btn btn-sm btn-lab-outline">{{ __('ui.components.tables.view') }}</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 6. Alerts & Toastr --}}
    <section class="mb-5" data-aos="fade-up">
        <h2 class="h4 fw-bold mb-3">{{ __('ui.components.alerts_title') }}</h2>
        <div class="lab-card p-4">
            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ __('ui.components.alerts.success') }}</span>
            </div>
            <div class="alert alert-info d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ __('ui.components.alerts.info') }}</span>
            </div>
            <div class="alert alert-warning d-flex align-items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ __('ui.components.alerts.warning') }}</span>
            </div>
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                <i class="fa-solid fa-circle-xmark"></i>
                <span>{{ __('ui.components.alerts.danger') }}</span>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-lab-secondary" onclick="toastr.success(@json(__('ui.components.alerts.success')))">
                    {{ __('ui.components.alerts.toast_success') }}
                </button>
                <button type="button" class="btn btn-sm btn-danger rounded-3" onclick="toastr.error(@json(__('ui.components.alerts.danger')))">
                    {{ __('ui.components.alerts.toast_error') }}
                </button>
                <button type="button" class="btn btn-sm btn-lab-primary" onclick="toastr.info(@json(__('ui.components.alerts.info')))">
                    {{ __('ui.components.alerts.toast_info') }}
                </button>
            </div>
        </div>
    </section>

    {{-- 7. Badges --}}
    <section data-aos="fade-up">
        <h2 class="h4 fw-bold mb-3">{{ __('ui.components.badges_title') }}</h2>
        <div class="lab-card p-4 d-flex flex-wrap gap-2">
            <span class="badge-lab-neutral">{{ __('ui.components.statuses.pending') }}</span>
            <span class="badge-lab-blue">{{ __('ui.components.statuses.confirmed') }}</span>
            <span class="badge-lab-green">{{ __('ui.components.statuses.completed') }}</span>
            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">{{ __('ui.components.statuses.cancelled') }}</span>
            <span class="badge-lab-blue">{{ __('ui.components.statuses.owner') }}</span>
            <span class="badge-lab-green">{{ __('ui.components.statuses.accountant') }}</span>
            <span class="badge-lab-neutral">{{ __('ui.components.statuses.staff') }}</span>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/aos/aos.js') }}" defer></script>
<script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
<script src="{{ asset('vendor/toastr/toastr.min.js') }}" defer></script>
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}" defer></script>
<script src="{{ asset('vendor/datatables/js/dataTables.bootstrap5.min.js') }}" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var table = $('#demoComponentsTable').DataTable({
            pageLength: 5,
            lengthChange: false,
            language: {
                search: '',
                searchPlaceholder: @json(__('ui.components.tables.search_placeholder'))
            }
        });

        $('#demoStatusFilter').on('change', function () {
            table.column(3).search(this.value).draw();
        });
    });
</script>
@endpush
