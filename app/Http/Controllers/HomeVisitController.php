<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\HomeVisitStatus;
use App\Models\HomeVisit;
use App\Repositories\CustomerRepository;
use App\Repositories\HomeVisitRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
     * Display a paginated list of home visits.
     */
    public function index(): View
    {
        return view('dashboard.home-visits.index', [
            'homeVisits' => $this->homeVisits->paginate(),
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
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'uuid', 'exists:customers,id'],
            'staff_id' => ['nullable', 'uuid', 'exists:users,id'],
            'address' => ['required', 'string'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', Rule::enum(HomeVisitStatus::class)],
            'notes' => ['nullable', 'string'],
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['uuid', 'exists:services,id'],
        ]);

        $serviceIds = $validated['service_ids'];
        unset($validated['service_ids']);

        $this->homeVisits->create($validated, $serviceIds);

        return redirect()->route('home-visits.index')->with('success', 'Home visit booked successfully.');
    }

    /**
     * Display the specified home visit.
     */
    public function show(HomeVisit $homeVisit): View
    {
        return view('dashboard.home-visits.show', [
            'homeVisit' => $this->homeVisits->findById($homeVisit->id) ?? $homeVisit,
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
    public function update(Request $request, HomeVisit $homeVisit): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'uuid', 'exists:customers,id'],
            'staff_id' => ['nullable', 'uuid', 'exists:users,id'],
            'address' => ['required', 'string'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['required', Rule::enum(HomeVisitStatus::class)],
            'notes' => ['nullable', 'string'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['uuid', 'exists:services,id'],
        ]);

        $serviceIds = $validated['service_ids'] ?? null;
        unset($validated['service_ids']);

        $this->homeVisits->update($homeVisit, $validated, $serviceIds);

        return redirect()->route('home-visits.index')->with('success', 'Home visit updated successfully.');
    }

    /**
     * Delete the specified home visit.
     */
    public function destroy(HomeVisit $homeVisit): RedirectResponse
    {
        $this->homeVisits->delete($homeVisit);

        return redirect()->route('home-visits.index')->with('success', 'Home visit deleted successfully.');
    }
}
