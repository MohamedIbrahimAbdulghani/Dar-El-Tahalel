<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\HomeVisitStatus;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Models\Campaign;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\HomeVisit;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\StockMovement;
use App\Models\Supplier;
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

    public function test_dev_full_sample_seeder_maintains_cross_module_consistency(): void
    {
        $this->seed(DevFullSampleSeeder::class);

        $this->assertSame(45, Service::query()->count());
        $this->assertSame(3, Service::query()->where('is_active', false)->count());
        $this->assertGreaterThanOrEqual(60, Customer::query()->count());
        $this->assertSame(120, HomeVisit::query()->count());
        $this->assertSame(8, Supplier::query()->count());
        $this->assertSame(40, InventoryItem::query()->count());
        $this->assertGreaterThanOrEqual(280, StockMovement::query()->count());
        $this->assertSame(8, Campaign::query()->count());
        $this->assertSame(25, ContactMessage::query()->count());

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

        // Every inventory item's quantity matches sequential replay of its stock movements
        $items = InventoryItem::query()->with(['stockMovements' => fn ($q) => $q->orderBy('created_at')->orderBy('id')])->get();
        foreach ($items as $item) {
            $computed = 0.0;
            foreach ($item->stockMovements as $movement) {
                $computed = match ($movement->type) {
                    StockMovementType::In => max(0.0, $computed + (float) $movement->quantity),
                    StockMovementType::Out => max(0.0, $computed - (float) $movement->quantity),
                    StockMovementType::Adjustment => max(0.0, (float) $movement->quantity),
                };
            }
            $this->assertEqualsWithDelta($computed, (float) $item->quantity, 0.01);
        }
    }
}
