<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\InventoryCategory;
use App\Models\InventoryItem;
use App\Repositories\InventoryItemRepository;
use App\Repositories\SupplierRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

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
     * Display a Yajra DataTable or AJAX dataset of inventory items.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $category = $request->string('category')->toString();
            $stockFilter = $request->string('stock_filter')->toString();

            $query = InventoryItem::query()
                ->with('supplier')
                ->when($category !== '', fn ($q) => $q->where('category', $category))
                ->when($stockFilter === 'low', fn ($q) => $q->whereColumn('quantity', '<=', 'min_quantity'))
                ->when($stockFilter === 'expiring', fn ($q) => $q->whereNotNull('expiry_date')->whereBetween('expiry_date', [now()->toDateString(), now()->addDays(30)->toDateString()]))
                ->when($stockFilter === 'expired', fn ($q) => $q->whereNotNull('expiry_date')->where('expiry_date', '<', now()->toDateString()))
                ->orderBy('name');

            return DataTables::eloquent($query)
                ->addColumn('supplier_name', fn (InventoryItem $item): string => $item->supplier?->name ?? '—')
                ->addColumn('category_label', fn (InventoryItem $item): string => __('ui.inventory.categories.' . ($item->category?->value ?? 'test_kits')))
                ->editColumn('sku', fn (InventoryItem $item): string => $item->sku ?? '—')
                ->addColumn('is_low', fn (InventoryItem $item): bool => (float) $item->quantity <= (float) $item->min_quantity)
                ->editColumn('expiry_date', fn (InventoryItem $item): string => $item->expiry_date?->format('Y-m-d') ?? '—')
                ->addColumn('is_expired', fn (InventoryItem $item): bool => $item->expiry_date !== null && $item->expiry_date->isPast())
                ->addColumn('show_url', fn (InventoryItem $item): string => route('inventory-items.show', $item))
                ->addColumn('edit_url', fn (InventoryItem $item): string => route('inventory-items.edit', $item))
                ->addColumn('destroy_url', fn (InventoryItem $item): string => route('inventory-items.destroy', $item))
                ->toJson();
        }

        return view('dashboard.inventory-items.index', [
            'categories' => InventoryCategory::cases(),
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

        return redirect()->route('inventory-items.index')->with('success', __('ui.inventory.created_success'));
    }

    /**
     * Display the specified inventory item.
     */
    public function show(InventoryItem $inventoryItem): View
    {
        return view('dashboard.inventory-items.show', [
            'inventoryItem' => $this->inventoryItems->findById($inventoryItem->id) ?? $inventoryItem->load(['supplier', 'stockMovements.user']),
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

        return redirect()->route('inventory-items.index')->with('success', __('ui.inventory.updated_success'));
    }

    /**
     * Delete the specified inventory item.
     */
    public function destroy(Request $request, InventoryItem $inventoryItem): RedirectResponse|JsonResponse
    {
        $this->inventoryItems->delete($inventoryItem);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.inventory.deleted_success'),
            ]);
        }

        return redirect()->route('inventory-items.index')->with('success', __('ui.inventory.deleted_success'));
    }
}
