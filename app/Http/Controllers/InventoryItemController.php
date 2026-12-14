<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\InventoryCategory;
use App\Models\InventoryItem;
use App\Repositories\InventoryItemRepository;
use App\Repositories\SupplierRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manages laboratory inventory items.
 */
class InventoryItemController extends Controller
{
    /**
     * Inject required repositories.
     */
    public function __construct(
        private readonly InventoryItemRepository $inventoryItems,
        private readonly SupplierRepository $suppliers,
    ) {}

    /**
     * Display a paginated list of inventory items.
     */
    public function index(): View
    {
        return view('dashboard.inventory-items.index', [
            'inventoryItems' => $this->inventoryItems->paginate(),
        ]);
    }

    /**
     * Show the form for creating a new inventory item.
     */
    public function create(): View
    {
        return view('dashboard.inventory-items.create', [
            'suppliers' => $this->suppliers->getActive(),
            'categories' => InventoryCategory::cases(),
        ]);
    }

    /**
     * Store a newly created inventory item.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'uuid', 'exists:suppliers,id'],
            'category' => ['required', Rule::enum(InventoryCategory::class)],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:inventory_items,sku'],
            'unit' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'min_quantity' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
        ]);

        $this->inventoryItems->create($validated);

        return redirect()->route('inventory-items.index')->with('success', 'Inventory item created successfully.');
    }

    /**
     * Display the specified inventory item.
     */
    public function show(InventoryItem $inventoryItem): View
    {
        return view('dashboard.inventory-items.show', [
            'inventoryItem' => $this->inventoryItems->findById($inventoryItem->id) ?? $inventoryItem,
        ]);
    }

    /**
     * Show the form for editing the specified inventory item.
     */
    public function edit(InventoryItem $inventoryItem): View
    {
        return view('dashboard.inventory-items.edit', [
            'inventoryItem' => $inventoryItem,
            'suppliers' => $this->suppliers->getActive(),
            'categories' => InventoryCategory::cases(),
        ]);
    }

    /**
     * Update the specified inventory item.
     */
    public function update(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['nullable', 'uuid', 'exists:suppliers,id'],
            'category' => ['required', Rule::enum(InventoryCategory::class)],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('inventory_items', 'sku')->ignore($inventoryItem->id)],
            'unit' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'min_quantity' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
        ]);

        $this->inventoryItems->update($inventoryItem, $validated);

        return redirect()->route('inventory-items.index')->with('success', 'Inventory item updated successfully.');
    }

    /**
     * Delete the specified inventory item.
     */
    public function destroy(InventoryItem $inventoryItem): RedirectResponse
    {
        $this->inventoryItems->delete($inventoryItem);

        return redirect()->route('inventory-items.index')->with('success', 'Inventory item deleted successfully.');
    }
}
