<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\StockMovementType;
use App\Models\StockMovement;
use App\Repositories\InventoryItemRepository;
use App\Repositories\StockMovementRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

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
     * Display a Yajra DataTable or AJAX dataset of stock movements.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $type = $request->string('type')->toString();

            $query = StockMovement::query()
                ->with(['inventoryItem', 'user'])
                ->when($type !== '', fn ($q) => $q->where('type', $type))
                ->latest();

            return DataTables::eloquent($query)
                ->addColumn('item_name', fn (StockMovement $m): string => $m->inventoryItem?->name ?? '—')
                ->addColumn('user_name', fn (StockMovement $m): string => $m->user?->name ?? '—')
                ->addColumn('type_value', fn (StockMovement $m): string => $m->type?->value ?? 'in')
                ->addColumn('type_label', fn (StockMovement $m): string => __('ui.stock_movements.types.' . ($m->type?->value ?? 'in')))
                ->editColumn('notes', fn (StockMovement $m): string => $m->notes ?? '—')
                ->editColumn('created_at', fn (StockMovement $m): string => $m->created_at?->format('Y-m-d H:i') ?? '—')
                ->addColumn('show_url', fn (StockMovement $m): string => route('stock-movements.show', $m))
                ->addColumn('edit_url', fn (StockMovement $m): string => route('stock-movements.edit', $m))
                ->addColumn('destroy_url', fn (StockMovement $m): string => route('stock-movements.destroy', $m))
                ->toJson();
        }

        return view('dashboard.stock-movements.index', [
            'types' => StockMovementType::cases(),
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

        return redirect()->route('stock-movements.index')->with('success', __('ui.stock_movements.created_success'));
    }

    /**
     * Display the specified stock movement.
     */
    public function show(StockMovement $stockMovement): View
    {
        return view('dashboard.stock-movements.show', [
            'stockMovement' => $this->stockMovements->findById($stockMovement->id) ?? $stockMovement->load(['inventoryItem', 'user']),
        ]);
    }

    /**
     * Show the form for editing the specified stock movement.
     */
    public function edit(StockMovement $stockMovement): View
    {
        return view('dashboard.stock-movements.edit', [
            'stockMovement' => $stockMovement->load('inventoryItem'),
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

        return redirect()->route('stock-movements.index')->with('success', __('ui.stock_movements.updated_success'));
    }

    /**
     * Delete the specified stock movement.
     */
    public function destroy(Request $request, StockMovement $stockMovement): RedirectResponse|JsonResponse
    {
        $this->stockMovements->delete($stockMovement);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.stock_movements.deleted_success'),
            ]);
        }

        return redirect()->route('stock-movements.index')->with('success', __('ui.stock_movements.deleted_success'));
    }
}
