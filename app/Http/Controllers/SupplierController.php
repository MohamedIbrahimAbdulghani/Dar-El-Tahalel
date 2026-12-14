<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Supplier;
use App\Repositories\SupplierRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages laboratory supplier companies.
 */
class SupplierController extends Controller
{
    /**
     * Inject the supplier repository.
     */
    public function __construct(
        private readonly SupplierRepository $suppliers,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of suppliers.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Supplier::query()
                ->withSum('purchases', 'amount')
                ->withSum([
                    'transactions' => fn ($q) => $q->where('type', TransactionType::Expense->value),
                ], 'amount')
                ->orderBy('name');

            return DataTables::eloquent($query)
                ->editColumn('contact_person', fn (Supplier $s): string => $s->contact_person ?? '—')
                ->addColumn('balance', function (Supplier $s): string {
                    $purchases = (float) ($s->purchases_sum_amount ?? 0);
                    $paid = (float) ($s->transactions_sum_amount ?? 0);

                    return number_format($purchases - $paid, 2);
                })
                ->addColumn('show_url', fn (Supplier $s): string => route('suppliers.show', $s))
                ->addColumn('edit_url', fn (Supplier $s): string => route('suppliers.edit', $s))
                ->addColumn('destroy_url', fn (Supplier $s): string => route('suppliers.destroy', $s))
                ->toJson();
        }

        return view('dashboard.suppliers.index');
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create(): View
    {
        return view('dashboard.suppliers.create');
    }

    /**
     * Store a newly created supplier.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $this->suppliers->create($validated);

        return redirect()->route('suppliers.index')->with('success', __('ui.suppliers.created_success'));
    }

    /**
     * Display the specified supplier.
     */
    public function show(Supplier $supplier): View
    {
        $loaded = $this->suppliers->findById($supplier->id) ?? $supplier->load(['purchases', 'transactions']);

        return view('dashboard.suppliers.show', [
            'supplier' => $loaded,
            'balance' => $loaded->calculateBalance(),
        ]);
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(Supplier $supplier): View
    {
        return view('dashboard.suppliers.edit', [
            'supplier' => $supplier,
        ]);
    }

    /**
     * Update the specified supplier.
     */
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $this->suppliers->update($supplier, $validated);

        return redirect()->route('suppliers.index')->with('success', __('ui.suppliers.updated_success'));
    }

    /**
     * Delete the specified supplier.
     */
    public function destroy(Request $request, Supplier $supplier): RedirectResponse|JsonResponse
    {
        $this->suppliers->delete($supplier);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.suppliers.deleted_success'),
            ]);
        }

        return redirect()->route('suppliers.index')->with('success', __('ui.suppliers.deleted_success'));
    }
}
