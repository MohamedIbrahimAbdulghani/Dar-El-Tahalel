<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines categories for laboratory inventory items.
 */
enum InventoryCategory: string
{
    case TestKits = 'test_kits';
    case Equipment = 'equipment';
    case RawMaterials = 'raw_materials';

    /**
     * Get the human-readable label for the category.
     */
    public function label(): string
    {
        return match ($this) {
            self::TestKits => 'Test Kits',
            self::Equipment => 'Equipment',
            self::RawMaterials => 'Raw Materials',
        };
    }
}
