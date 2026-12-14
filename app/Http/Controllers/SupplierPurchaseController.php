<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\SupplierPurchase;
use App\Repositories\SupplierPurchaseRepository;
use App\Repositories\SupplierRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
     * Display a paginated list of supplier purchases.
     */
    public function index(): View
    {
        return view('dashboard.supplier-purchases.index', [
            'supplierPurchases' => $this->supplierPurchases->paginate(),
        ]);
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

        return redirect()->route('supplier-purchases.index')->with('success', 'Supplier purchase recorded successfully.');
    }

    /**
     * Display the specified supplier purchase.
     */
    public function show(SupplierPurchase $supplierPurchase): View
    {
        return view('dashboard.supplier-purchases.show', [
            'supplierPurchase' => $this->supplierPurchases->findById($supplierPurchase->id) ?? $supplierPurchase,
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

        return redirect()->route('supplier-purchases.index')->with('success', 'Supplier purchase updated successfully.');
    }

    /**
     * Delete the specified supplier purchase.
     */
    public function destroy(SupplierPurchase $supplierPurchase): RedirectResponse
    {
        $this->supplierPurchases->delete($supplierPurchase);

        return redirect()->route('supplier-purchases.index')->with('success', 'Supplier purchase deleted successfully.');
    }
}
