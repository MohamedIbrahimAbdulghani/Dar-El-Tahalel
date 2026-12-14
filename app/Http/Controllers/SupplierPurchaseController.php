<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\SupplierPurchase;
use App\Repositories\SupplierPurchaseRepository;
use App\Repositories\SupplierRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages supplier purchase invoices.
 */
class SupplierPurchaseController extends Controller
{
    /**
     * Inject required repositories.
     */
    public function __construct(
        private readonly SupplierPurchaseRepository $supplierPurchases,
        private readonly SupplierRepository $suppliers,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of supplier purchases.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = SupplierPurchase::query()
                ->with('supplier')
                ->latest('purchase_date');

            return DataTables::eloquent($query)
                ->addColumn('supplier_name', fn (SupplierPurchase $p): string => $p->supplier?->name ?? '—')
                ->editColumn('amount', fn (SupplierPurchase $p): string => number_format((float) $p->amount, 2))
                ->editColumn('purchase_date', fn (SupplierPurchase $p): string => $p->purchase_date?->format('Y-m-d') ?? '—')
                ->editColumn('notes', fn (SupplierPurchase $p): string => $p->notes ?? '—')
                ->addColumn('show_url', fn (SupplierPurchase $p): string => route('supplier-purchases.show', $p))
                ->addColumn('edit_url', fn (SupplierPurchase $p): string => route('supplier-purchases.edit', $p))
                ->addColumn('destroy_url', fn (SupplierPurchase $p): string => route('supplier-purchases.destroy', $p))
                ->toJson();
        }

        return view('dashboard.supplier-purchases.index');
    }

    /**
     * Show the form for creating a new supplier purchase.
     */
    public function create(): View
    {
        return view('dashboard.supplier-purchases.create', [
            'suppliers' => $this->suppliers->getActive(),
        ]);
    }

    /**
     * Store a newly created supplier purchase.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'uuid', 'exists:suppliers,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->supplierPurchases->create($validated);

        return redirect()->route('supplier-purchases.index')->with('success', __('ui.supplier_purchases.created_success'));
    }

    /**
     * Display the specified supplier purchase.
     */
    public function show(SupplierPurchase $supplierPurchase): View
    {
        return view('dashboard.supplier-purchases.show', [
            'supplierPurchase' => $this->supplierPurchases->findById($supplierPurchase->id) ?? $supplierPurchase->load('supplier'),
        ]);
    }

    /**
     * Show the form for editing the specified supplier purchase.
     */
    public function edit(SupplierPurchase $supplierPurchase): View
    {
        return view('dashboard.supplier-purchases.edit', [
            'supplierPurchase' => $supplierPurchase,
            'suppliers' => $this->suppliers->getActive(),
        ]);
    }

    /**
     * Update the specified supplier purchase.
     */
    public function update(Request $request, SupplierPurchase $supplierPurchase): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'uuid', 'exists:suppliers,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->supplierPurchases->update($supplierPurchase, $validated);

        return redirect()->route('supplier-purchases.index')->with('success', __('ui.supplier_purchases.updated_success'));
    }

    /**
     * Delete the specified supplier purchase.
     */
    public function destroy(Request $request, SupplierPurchase $supplierPurchase): RedirectResponse|JsonResponse
    {
        $this->supplierPurchases->delete($supplierPurchase);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.supplier_purchases.deleted_success'),
            ]);
        }

        return redirect()->route('supplier-purchases.index')->with('success', __('ui.supplier_purchases.deleted_success'));
    }
}
