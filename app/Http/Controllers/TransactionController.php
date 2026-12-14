<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Repositories\CustomerRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\TransactionRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

/**
 * Manages laboratory financial transactions.
 */
class TransactionController extends Controller
{
    /**
     * Inject required repositories.
     */
    public function __construct(
        private readonly TransactionRepository $transactions,
        private readonly CustomerRepository $customers,
        private readonly SupplierRepository $suppliers,
    ) {}

    /**
     * Display a Yajra DataTable or AJAX dataset of transactions and financial summary.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $type = $request->string('type')->toString();
            $date = $request->string('date')->toString();

            $query = Transaction::query()
                ->with(['user', 'customer', 'supplier'])
                ->when($type !== '', fn ($q) => $q->where('type', $type))
                ->when($date !== '', fn ($q) => $q->whereDate('transaction_date', $date))
                ->latest('transaction_date');

            return DataTables::eloquent($query)
                ->addColumn('type_value', fn (Transaction $t): string => $t->type?->value ?? 'income')
                ->addColumn('type_label', fn (Transaction $t): string => __('ui.transactions.types.' . ($t->type?->value ?? 'income')))
                ->editColumn('amount', fn (Transaction $t): string => number_format((float) $t->amount, 2))
                ->editColumn('transaction_date', fn (Transaction $t): string => $t->transaction_date?->format('Y-m-d') ?? '—')
                ->addColumn('party_name', fn (Transaction $t): string => $t->customer?->name ?? $t->supplier?->name ?? '—')
                ->addColumn('user_name', fn (Transaction $t): string => $t->user?->name ?? '—')
                ->addColumn('show_url', fn (Transaction $t): string => route('transactions.show', $t))
                ->addColumn('edit_url', fn (Transaction $t): string => route('transactions.edit', $t))
                ->addColumn('destroy_url', fn (Transaction $t): string => route('transactions.destroy', $t))
                ->toJson();
        }

        return view('dashboard.transactions.index', [
            'summary' => $this->transactions->getSummary(),
            'types' => TransactionType::cases(),
        ]);
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create(): View
    {
        return view('dashboard.transactions.create', [
            'customers' => $this->customers->all(),
            'suppliers' => $this->suppliers->getActive(),
            'types' => TransactionType::cases(),
        ]);
    }

    /**
     * Store a newly created transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'uuid', 'exists:customers,id'],
            'supplier_id' => ['nullable', 'uuid', 'exists:suppliers,id'],
            'home_visit_id' => ['nullable', 'uuid', 'exists:home_visits,id'],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
        ]);

        $validated['user_id'] = (string) Auth::id();

        $this->transactions->create($validated);

        return redirect()->route('transactions.index')->with('success', __('ui.transactions.created_success'));
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction): View
    {
        return view('dashboard.transactions.show', [
            'transaction' => $this->transactions->findById($transaction->id) ?? $transaction->load(['user', 'customer', 'supplier', 'homeVisit']),
        ]);
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction): View
    {
        return view('dashboard.transactions.edit', [
            'transaction' => $transaction,
            'customers' => $this->customers->all(),
            'suppliers' => $this->suppliers->getActive(),
            'types' => TransactionType::cases(),
        ]);
    }

    /**
     * Update the specified transaction.
     */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'uuid', 'exists:customers,id'],
            'supplier_id' => ['nullable', 'uuid', 'exists:suppliers,id'],
            'home_visit_id' => ['nullable', 'uuid', 'exists:home_visits,id'],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
        ]);

        $this->transactions->update($transaction, $validated);

        return redirect()->route('transactions.index')->with('success', __('ui.transactions.updated_success'));
    }

    /**
     * Soft-delete the specified transaction.
     */
    public function destroy(Request $request, Transaction $transaction): RedirectResponse|JsonResponse
    {
        $this->transactions->delete($transaction);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => __('ui.transactions.deleted_success'),
            ]);
        }

        return redirect()->route('transactions.index')->with('success', __('ui.transactions.deleted_success'));
    }
}
