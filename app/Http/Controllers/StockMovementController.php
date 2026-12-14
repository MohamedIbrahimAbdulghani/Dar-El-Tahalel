<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\StockMovementType;
use App\Models\StockMovement;
use App\Repositories\InventoryItemRepository;
use App\Repositories\StockMovementRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manages inventory stock movements.
 */
class StockMovementController extends Controller
{
    /**
     * Inject required repositories.
     */
    public function __construct(
        private readonly StockMovementRepository $stockMovements,
        private readonly InventoryItemRepository $inventoryItems,
    ) {}

    /**
     * Display a paginated list of stock movements.
     */
    public function index(): View
    {
        return view('dashboard.stock-movements.index', [
            'stockMovements' => $this->stockMovements->paginate(),
        ]);
    }

    /**
     * Show the form for recording a new stock movement.
     */
    public function create(): View
    {
        return view('dashboard.stock-movements.create', [
            'inventoryItems' => $this->inventoryItems->all(),
            'types' => StockMovementType::cases(),
        ]);
    }

    /**
     * Store a newly created stock movement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_item_id' => ['required', 'uuid', 'exists:inventory_items,id'],
            'type' => ['required', Rule::enum(StockMovementType::class)],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = (string) Auth::id();

        $this->stockMovements->create($validated);

        return redirect()->route('stock-movements.index')->with('success', 'Stock movement recorded successfully.');
    }

    /**
     * Display the specified stock movement.
     */
    public function show(StockMovement $stockMovement): View
    {
        return view('dashboard.stock-movements.show', [
            'stockMovement' => $this->stockMovements->findById($stockMovement->id) ?? $stockMovement,
        ]);
    }

    /**
     * Show the form for editing the specified stock movement.
     */
    public function edit(StockMovement $stockMovement): View
    {
        return view('dashboard.stock-movements.edit', [
            'stockMovement' => $stockMovement,
            'inventoryItems' => $this->inventoryItems->all(),
            'types' => StockMovementType::cases(),
        ]);
    }

    /**
     * Update the specified stock movement.
     */
    public function update(Request $request, StockMovement $stockMovement): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        $this->stockMovements->update($stockMovement, $validated);

        return redirect()->route('stock-movements.index')->with('success', 'Stock movement updated successfully.');
    }

    /**
     * Delete the specified stock movement.
     */
    public function destroy(StockMovement $stockMovement): RedirectResponse
    {
        $this->stockMovements->delete($stockMovement);

        return redirect()->route('stock-movements.index')->with('success', 'Stock movement deleted successfully.');
    }
}
