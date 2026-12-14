<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Transaction;
use Database\Seeders\DevFullSampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies DevFullSampleSeeder runs cleanly and maintains cross-module consistency.
 */
class DevFullSampleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_dev_full_sample_seeder_maintains_booking_finance_and_inventory_consistency(): void
    {
        $this->seed(DevFullSampleSeeder::class);

        $this->assertGreaterThanOrEqual(40, \App\Models\Customer::query()->count());
        $this->assertSame(80, HomeVisit::query()->count());
        $this->assertSame(30, InventoryItem::query()->count());
        $this->assertSame(15, \App\Models\ContactMessage::query()->count());
        $this->assertSame(6, \App\Models\Supplier::query()->count());

        // Every completed visit has exactly 1 matching income transaction; others have 0
        $visits = HomeVisit::query()->with('services')->get();
        foreach ($visits as $visit) {
            $txCount = Transaction::query()
                ->where('home_visit_id', $visit->id)
                ->where('type', TransactionType::Income->value)
                ->where('category', 'home_visit')
                ->count();

            if ($visit->status === HomeVisitStatus::Completed) {
                $this->assertSame(1, $txCount);
                $expectedTotal = round((float) $visit->services->sum(fn ($s): float => (float) $s->pivot->price), 2);
                $tx = Transaction::query()->where('home_visit_id', $visit->id)->firstOrFail();
                $this->assertEqualsWithDelta($expectedTotal, (float) $tx->amount, 0.01);
            } else {
                $this->assertSame(0, $txCount);
            }
        }

        // Every inventory item's quantity matches the net of its stock movements
        $items = InventoryItem::query()->with('stockMovements')->get();
        foreach ($items as $item) {
            $inSum = (float) $item->stockMovements->where('type', StockMovementType::In)->sum('quantity');
            $outSum = (float) $item->stockMovements->where('type', StockMovementType::Out)->sum('quantity');
            $this->assertEqualsWithDelta(max(0, $inSum - $outSum), (float) $item->quantity, 0.01);
        }
    }
}
