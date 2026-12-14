<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\HomeVisitStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a home blood-draw booking for a customer.
 */
class HomeVisit extends Model
{
    use HasFactory;
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'staff_id',
        'address',
        'scheduled_at',
        'status',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'status' => HomeVisitStatus::class,
        ];
    }

    /**
     * Get the customer who booked the home visit.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the staff member assigned to the home visit.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /**
     * Get the lab services requested for this home visit.
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'home_visit_service')
            ->withPivot('price');
    }

    /**
     * Get financial transactions associated with this home visit.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
