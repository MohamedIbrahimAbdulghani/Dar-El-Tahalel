<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\HomeVisitStatus;
use App\Http\Requests\StoreHomeVisitRequest;
use App\Http\Requests\UpdateHomeVisitRequest;
use App\Models\HomeVisit;
use App\Repositories\CustomerRepository;
use App\Repositories\HomeVisitRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages home blood-draw bookings.
 */
class HomeVisitController extends Controller
{
    /**
     * Inject required repositories.
     */
    public function __construct(
        private readonly HomeVisitRepository $homeVisits,
        private readonly CustomerRepository $customers,
        private readonly ServiceRepository $services,
        private readonly UserRepository $users,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of home visits.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $status = $request->string('status')->toString();
            $date = $request->string('date')->toString();

            $query = $this->homeVisits->queryForDataTable(
                status: $status !== '' ? $status : null,
                date: $date !== '' ? $date : null,
            );

            return DataTables::eloquent($query)
                ->filter(function ($query) use ($request): void {
                    $search = trim((string) data_get($request->input('search'), 'value', ''));
                    if ($search === '') {
                        return;
                    }

                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery->where('address', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                                $customerQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('phone', 'like', "%{$search}%");
                            })
                            ->orWhereHas('staff', function ($staffQuery) use ($search): void {
                                $staffQuery->where('name', 'like', "%{$search}%");
                            });
                    });
                }, true)
                ->addColumn('customer_name', fn (HomeVisit $visit): string => $visit->customer?->name ?? '—')
                ->addColumn('customer_phone', fn (HomeVisit $visit): string => $visit->customer?->phone ?? '—')
                ->addColumn('staff_name', fn (HomeVisit $visit): string => $visit->staff?->name ?? __('ui.home_visits.unassigned'))
                ->addColumn('total_price', fn (HomeVisit $visit): string => number_format(
                    (float) $visit->services->sum(fn ($service): float => (float) $service->pivot->price),
                    2
                ))
                ->addColumn('services_count', fn (HomeVisit $visit): int => $visit->services->count())
                ->editColumn('scheduled_at', fn (HomeVisit $visit): string => $visit->scheduled_at?->format('Y-m-d H:i') ?? '—')
                ->addColumn('status_value', fn (HomeVisit $visit): string => $visit->status?->value ?? HomeVisitStatus::Pending->value)
                ->addColumn('status_label', fn (HomeVisit $visit): string => __('ui.components.statuses.' . ($visit->status?->value ?? HomeVisitStatus::Pending->value)))
                ->addColumn('show_url', fn (HomeVisit $visit): string => route('home-visits.show', $visit))
                ->addColumn('edit_url', fn (HomeVisit $visit): string => route('home-visits.edit', $visit))
                ->addColumn('status_url', fn (HomeVisit $visit): string => route('home-visits.update-status', $visit))
                ->addColumn('assign_url', fn (HomeVisit $visit): string => route('home-visits.assign-staff', $visit))
                ->addColumn('destroy_url', fn (HomeVisit $visit): string => route('home-visits.destroy', $visit))
                ->toJson();
        }

        return view('dashboard.home-visits.index', [
            'statuses' => HomeVisitStatus::cases(),
            'staff' => $this->users->getActiveStaff(),
        ]);
    }

    /**
     * Show the form for creating a new home visit.
     */
    public function create(): View
    {
        return view('dashboard.home-visits.create', [
            'customers' => $this->customers->all(),
            'services' => $this->services->getActive(),
            'staff' => $this->users->getActiveStaff(),
            'statuses' => HomeVisitStatus::cases(),
        ]);
    }

    /**
     * Store a newly created home visit.
     */
    public function store(StoreHomeVisitRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $serviceIds = $validated['service_ids'];
        unset($validated['service_ids']);

        $this->homeVisits->create($validated, $serviceIds);

        return redirect()
            ->route('home-visits.index')
            ->with('success', __('ui.home_visits.created_success'));
    }

    /**
     * Display the specified home visit.
     */
    public function show(HomeVisit $homeVisit): View
    {
        $visit = $this->homeVisits->findById($homeVisit->id) ?? $homeVisit->load(['customer', 'staff', 'services']);
        $totalPrice = (float) $visit->services->sum(fn ($service): float => (float) $service->pivot->price);

        return view('dashboard.home-visits.show', [
            'homeVisit' => $visit,
            'totalPrice' => $totalPrice,
            'statuses' => HomeVisitStatus::cases(),
            'staff' => $this->users->getActiveStaff(),
        ]);
    }

    /**
     * Show the form for editing the specified home visit.
     */
    public function edit(HomeVisit $homeVisit): View
    {
        return view('dashboard.home-visits.edit', [
            'homeVisit' => $this->homeVisits->findById($homeVisit->id) ?? $homeVisit,
            'customers' => $this->customers->all(),
            'services' => $this->services->getActive(),
            'staff' => $this->users->getActiveStaff(),
            'statuses' => HomeVisitStatus::cases(),
        ]);
    }

    /**
     * Update the specified home visit.
     */
    public function update(UpdateHomeVisitRequest $request, HomeVisit $homeVisit): RedirectResponse
    {
        $validated = $request->validated();
        $serviceIds = $validated['service_ids'] ?? null;
        unset($validated['service_ids']);

        $this->homeVisits->update($homeVisit, $validated, $serviceIds);

        return redirect()
            ->route('home-visits.index')
            ->with('success', __('ui.home_visits.updated_success'));
    }

    /**
     * Update only the status of the specified home visit.
     */
    public function updateStatus(Request $request, HomeVisit $homeVisit): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(HomeVisitStatus::class)],
        ], [
            'status.required' => __('ui.home_visits.validation.status_required'),
        ]);

        $this->homeVisits->update($homeVisit, ['status' => $validated['status']]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.home_visits.status_updated_success'),
                'status' => $homeVisit->fresh()->status?->value,
            ]);
        }

        return back()->with('success', __('ui.home_visits.status_updated_success'));
    }

    /**
     * Assign or unassign a staff member to the specified home visit.
     */
    public function assignStaff(Request $request, HomeVisit $homeVisit): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'staff_id' => ['nullable', 'uuid', 'exists:users,id'],
        ], [
            'staff_id.uuid' => __('ui.home_visits.validation.staff_invalid'),
            'staff_id.exists' => __('ui.home_visits.validation.staff_invalid'),
        ]);

        $this->homeVisits->update($homeVisit, ['staff_id' => $validated['staff_id'] ?? null]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.home_visits.staff_assigned_success'),
            ]);
        }

        return back()->with('success', __('ui.home_visits.staff_assigned_success'));
    }

    /**
     * Delete the specified home visit.
     */
    public function destroy(Request $request, HomeVisit $homeVisit): RedirectResponse|JsonResponse
    {
        $this->homeVisits->delete($homeVisit);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.home_visits.deleted_success'),
            ]);
        }

        return redirect()
            ->route('home-visits.index')
            ->with('success', __('ui.home_visits.deleted_success'));
    }
}
