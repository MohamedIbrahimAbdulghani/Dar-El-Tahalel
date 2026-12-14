<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Repositories\CustomerRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages laboratory customers.
 */
class CustomerController extends Controller
{
    /**
     * Inject the customer repository.
     */
    public function __construct(
        private readonly CustomerRepository $customers,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of customers.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Customer::query()
                ->withCount('homeVisits')
                ->latest();

            return DataTables::eloquent($query)
                ->editColumn('email', fn (Customer $customer): string => $customer->email ?? '—')
                ->editColumn('address', fn (Customer $customer): string => $customer->address ?? '—')
                ->editColumn('created_at', fn (Customer $customer): string => $customer->created_at?->format('Y-m-d') ?? '—')
                ->addColumn('show_url', fn (Customer $customer): string => route('customers.show', $customer))
                ->addColumn('edit_url', fn (Customer $customer): string => route('customers.edit', $customer))
                ->addColumn('destroy_url', fn (Customer $customer): string => route('customers.destroy', $customer))
                ->toJson();
        }

        return view('dashboard.customers.index');
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create(): View
    {
        return view('dashboard.customers.create');
    }

    /**
     * Store a newly created customer.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'unique:customers,phone'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->customers->create($validated);

        return redirect()->route('customers.index')->with('success', __('ui.customers.created_success'));
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer): View
    {
        return view('dashboard.customers.show', [
            'customer' => $this->customers->findById($customer->id) ?? $customer->load('homeVisits'),
        ]);
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer): View
    {
        return view('dashboard.customers.edit', [
            'customer' => $customer,
        ]);
    }

    /**
     * Update the specified customer.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', Rule::unique('customers', 'phone')->ignore($customer->id)],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->customers->update($customer, $validated);

        return redirect()->route('customers.index')->with('success', __('ui.customers.updated_success'));
    }

    /**
     * Soft-delete the specified customer.
     */
    public function destroy(Request $request, Customer $customer): RedirectResponse|JsonResponse
    {
        $this->customers->delete($customer);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.customers.deleted_success'),
            ]);
        }

        return redirect()->route('customers.index')->with('success', __('ui.customers.deleted_success'));
    }
}
