<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests supplier, supplier purchase, and financial transaction features.
 */
class SupplierAndFinanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed roles before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    /**
     * Verify staff is forbidden from finance routes while accountant can manage them.
     */
    public function test_accountant_can_manage_suppliers_purchases_and_transactions_while_staff_is_forbidden(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole(UserRole::Staff->value);

        $accountant = User::factory()->create();
        $accountant->assignRole(UserRole::Accountant->value);

        $this->actingAs($staff)->get(route('suppliers.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('supplier-purchases.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('transactions.index'))->assertForbidden();

        $this->actingAs($accountant)->post(route('suppliers.store'), [
            'name' => 'Delta Medical Supplies',
            'phone' => '01033334444',
            'is_active' => '1',
        ])->assertRedirect(route('suppliers.index'));

        $supplier = Supplier::query()->where('name', 'Delta Medical Supplies')->firstOrFail();

        $this->actingAs($accountant)->post(route('supplier-purchases.store'), [
            'supplier_id' => $supplier->id,
            'amount' => 2500.00,
            'purchase_date' => now()->toDateString(),
            'notes' => 'Reagents invoice #1',
        ])->assertRedirect(route('supplier-purchases.index'));

        $this->actingAs($accountant)->post(route('transactions.store'), [
            'supplier_id' => $supplier->id,
            'type' => TransactionType::Expense->value,
            'amount' => 1000.00,
            'payment_method' => 'bank_transfer',
            'category' => 'supplier_payment',
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame(1500.0, $supplier->calculateBalance());

        $transaction = Transaction::query()->firstOrFail();
        $this->actingAs($accountant)->delete(route('transactions.destroy', $transaction))->assertRedirect(route('transactions.index'));
        $this->assertSoftDeleted('transactions', ['id' => $transaction->id]);
    }
}
