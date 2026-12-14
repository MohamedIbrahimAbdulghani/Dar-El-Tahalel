<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a laboratory supplier company.
 */
class Supplier extends Model
{
    use HasFactory;
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'contact_person',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get inventory items supplied by this company.
     */
    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    /**
     * Get purchases made from this supplier.
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(SupplierPurchase::class);
    }

    /**
     * Get financial transactions linked to this supplier.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Calculate the outstanding balance as total purchases minus expense payments.
     */
    public function calculateBalance(): float
    {
        $totalPurchases = (float) $this->purchases()->sum('amount');
        $totalPayments = (float) $this->transactions()
            ->where('type', TransactionType::Expense->value)
            ->sum('amount');

        return round($totalPurchases - $totalPayments, 2);
    }
}
