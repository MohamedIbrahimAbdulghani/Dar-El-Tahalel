<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Repositories\CustomerRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\TransactionRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
     * Display a paginated list of transactions and financial summary.
     */
    public function index(): View
    {
        return view('dashboard.transactions.index', [
            'transactions' => $this->transactions->paginate(),
            'summary' => $this->transactions->getSummary(),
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

        return redirect()->route('transactions.index')->with('success', 'Transaction recorded successfully.');
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction): View
    {
        return view('dashboard.transactions.show', [
            'transaction' => $this->transactions->findById($transaction->id) ?? $transaction,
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

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Soft-delete the specified transaction.
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->transactions->delete($transaction);

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
