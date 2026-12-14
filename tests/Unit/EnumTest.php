<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\CampaignStatus;
use App\Enums\HomeVisitStatus;
use App\Enums\InventoryCategory;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

/**
 * Verifies all PHP 8 domain enums and their labels.
 */
class EnumTest extends TestCase
{
    /**
     * Ensure all enum cases have expected string values and non-empty labels.
     */
    public function test_all_enums_have_expected_cases_and_labels(): void
    {
        $this->assertSame(['owner', 'accountant', 'staff'], array_column(UserRole::cases(), 'value'));
        $this->assertSame(['pending', 'confirmed', 'completed', 'cancelled'], array_column(HomeVisitStatus::cases(), 'value'));
        $this->assertSame(['test_kits', 'equipment', 'raw_materials'], array_column(InventoryCategory::cases(), 'value'));
        $this->assertSame(['in', 'out', 'adjustment'], array_column(StockMovementType::cases(), 'value'));
        $this->assertSame(['income', 'expense'], array_column(TransactionType::cases(), 'value'));
        $this->assertSame(['draft', 'sending', 'sent', 'failed'], array_column(CampaignStatus::cases(), 'value'));

        foreach (UserRole::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
        foreach (HomeVisitStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
        foreach (InventoryCategory::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
        foreach (StockMovementType::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
        foreach (TransactionType::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
        foreach (CampaignStatus::cases() as $case) {
            $this->assertNotEmpty($case->label());
        }
    }
}
