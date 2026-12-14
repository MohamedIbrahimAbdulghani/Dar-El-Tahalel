<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Service;
use App\Repositories\ServiceRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages laboratory test services and pricing.
 */
class ServiceController extends Controller
{
    /**
     * Inject the service repository.
     */
    public function __construct(
        private readonly ServiceRepository $services,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of services.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $category = $request->string('category')->toString();
            $status = $request->string('status')->toString();

            $query = Service::query()
                ->when($category !== '', fn ($q) => $q->where('category', $category))
                ->when($status === 'active' || $status === 'inactive', fn ($q) => $q->where('is_active', $status === 'active'))
                ->orderBy('category')
                ->orderBy('name_en');

            return DataTables::eloquent($query)
                ->editColumn('code', fn (Service $service): string => $service->code ?? '—')
                ->editColumn('price', fn (Service $service): string => number_format((float) $service->price, 2))
                ->addColumn('show_url', fn (Service $service): string => route('services.show', $service))
                ->addColumn('edit_url', fn (Service $service): string => route('services.edit', $service))
                ->addColumn('destroy_url', fn (Service $service): string => route('services.destroy', $service))
                ->toJson();
        }

        $categories = Service::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('dashboard.services.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        return view('dashboard.services.create');
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100', 'unique:services,code'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $this->services->create($validated);

        return redirect()->route('services.index')->with('success', __('ui.services.created_success'));
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service): View
    {
        return view('dashboard.services.show', [
            'service' => $service,
        ]);
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service): View
    {
        return view('dashboard.services.edit', [
            'service' => $service,
        ]);
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100', Rule::unique('services', 'code')->ignore($service->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $this->services->update($service, $validated);

        return redirect()->route('services.index')->with('success', __('ui.services.updated_success'));
    }

    /**
     * Delete the specified service.
     */
    public function destroy(Request $request, Service $service): RedirectResponse|JsonResponse
    {
        $this->services->delete($service);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.services.deleted_success'),
            ]);
        }

        return redirect()->route('services.index')->with('success', __('ui.services.deleted_success'));
    }
}
