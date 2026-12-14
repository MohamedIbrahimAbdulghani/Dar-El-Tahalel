@extends('layouts.public')

@section('title', __('ui.public.services_page_title'))

@push('styles')
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    @if ($services->isNotEmpty())
        <link href="{{ asset('vendor/datatables/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    @endif
@endpush

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $categories = $services->pluck('category')->unique()->filter()->values();
@endphp

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-aos="fade-up">
        <div>
            <h1 class="h2 fw-bold mb-1">{{ __('ui.public.services_page_title') }}</h1>
            <p class="text-muted-brand mb-0">{{ __('ui.public.services_page_subtitle') }}</p>
        </div>
        <a href="{{ route('public.home-visit') }}" class="btn btn-lab-secondary">
            <i class="fa-solid fa-house-medical me-1"></i>
            {{ __('ui.public.cta_book') }}
        </a>
    </div>

    <div class="lab-card lab-card-dome" data-aos="fade-up">
        <div class="lab-dome-bar"></div>
        <div class="p-4">
            <div class="row g-3 mb-4">
                <div class="col-md-4 ms-auto">
                    <select id="servicesCategoryFilter" class="form-select">
                        <option value="">{{ __('ui.public.all_categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($services->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-solid fa-vials fs-2 text-muted-brand mb-2"></i>
                    <p class="text-muted-brand mb-0">{{ __('ui.public.no_services_found') }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table id="publicServicesTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>{{ __('ui.public.service_code') }}</th>
                                <th>{{ __('ui.public.service_category') }}</th>
                                <th>{{ __('ui.public.service_name') }}</th>
                                <th>{{ __('ui.public.service_price') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($services as $service)
                                <tr>
                                    <td class="text-muted-brand fw-semibold">{{ $service->code ?? '—' }}</td>
                                    <td><span class="badge-lab-blue">{{ $service->category }}</span></td>
                                    <td>
                                        <div class="fw-bold">{{ $isRtl ? $service->name_ar : $service->name_en }}</div>
                                        <small class="text-muted-brand">{{ $isRtl ? $service->name_en : $service->name_ar }}</small>
                                    </td>
                                    <td class="fw-bold text-brand-green">
                                        {{ number_format((float) $service->price, 2) }} {{ __('ui.public.currency') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/aos/aos.js') }}" defer></script>
@if ($services->isNotEmpty())
<script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}" defer></script>
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}" defer></script>
<script src="{{ asset('vendor/datatables/js/dataTables.bootstrap5.min.js') }}" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var table = $('#publicServicesTable').DataTable({
            pageLength: 15,
            language: {
                search: '',
                searchPlaceholder: @json(__('ui.public.search_services'))
            }
        });

        $('#servicesCategoryFilter').on('change', function () {
            table.column(1).search(this.value).draw();
        });
    });
</script>
@endif
@endpush
