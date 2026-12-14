<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\HomeVisitStatus;
use App\Enums\TransactionType;
use App\Enums\UserRole;
use App\Models\HomeVisit;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\NewHomeVisitNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/**
 * Handles database operations for home blood-draw visits.
 */
class HomeVisitRepository
{
    /**
     * Build the base query for the home visits DataTable with optional filters.
     */
    public function queryForDataTable(?string $status = null, ?string $date = null): Builder
    {
        return HomeVisit::query()
            ->with(['customer', 'staff', 'services'])
            ->when(
                filled($status),
                fn (Builder $query): Builder => $query->where('status', $status)
            )
            ->when(
                filled($date),
                fn (Builder $query): Builder => $query->whereDate('scheduled_at', $date)
            )
            ->latest('scheduled_at');
    }

    /**
     * Get paginated home visits with customer, staff, and services eager loaded.
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return HomeVisit::query()
            ->with(['customer', 'staff', 'services'])
            ->latest('scheduled_at')
            ->paginate($perPage);
    }

    /**
     * Find a home visit by UUID with related models loaded.
     */
    public function findById(string $id): ?HomeVisit
    {
        return HomeVisit::query()
            ->with(['customer', 'staff', 'services', 'transactions'])
            ->find($id);
    }

    /**
     * Create a home visit, attach requested services with booking prices,
     * and create an income transaction if created as completed.
     *
     * @param array<string, mixed> $data
     * @param list<string> $serviceIds
     */
    public function create(
        array $data,
        array $serviceIds = [],
        ?string $actorUserId = null,
        ?string $transactionDate = null,
    ): HomeVisit {
        $homeVisit = DB::transaction(function () use ($data, $serviceIds, $actorUserId, $transactionDate): HomeVisit {
            $homeVisit = HomeVisit::query()->create($data);

            if ($serviceIds !== []) {
                $homeVisit->services()->sync($this->buildServicePivot($serviceIds));
            }

            $homeVisit->load(['customer', 'staff', 'services']);

            if ($homeVisit->status === HomeVisitStatus::Completed) {
                $this->createCompletedIncomeTransaction(
                    $homeVisit,
                    $actorUserId ?? Auth::id(),
                    $transactionDate
                );
            }

            return $homeVisit;
        });

        $owners = User::query()
            ->where('is_active', true)
            ->whereHas('roles', fn (Builder $query): Builder => $query->where('name', UserRole::Owner->value))
            ->get();

        if ($owners->isNotEmpty()) {
            Notification::send($owners, new NewHomeVisitNotification($homeVisit));
        }

        return $homeVisit;
    }

    /**
     * Update a home visit, optionally sync its requested services, and sync
     * the auto-created income transaction atomically when status transitions.
     *
     * @param array<string, mixed> $data
     * @param list<string>|null $serviceIds
     */
    public function update(
        HomeVisit $homeVisit,
        array $data,
        ?array $serviceIds = null,
        ?string $actorUserId = null,
        ?string $transactionDate = null,
    ): HomeVisit {
        return DB::transaction(function () use ($homeVisit, $data, $serviceIds, $actorUserId, $transactionDate): HomeVisit {
            $previousStatus = $homeVisit->status;

            $homeVisit->update($data);

            if ($serviceIds !== null) {
                $homeVisit->services()->sync($this->buildServicePivot($serviceIds));
            }

            $homeVisit->load(['customer', 'staff', 'services']);
            $newStatus = $homeVisit->status;

            if ($newStatus === HomeVisitStatus::Completed) {
                $this->createCompletedIncomeTransaction(
                    $homeVisit,
                    $actorUserId ?? Auth::id(),
                    $transactionDate
                );
            } elseif ($previousStatus === HomeVisitStatus::Completed && $newStatus !== HomeVisitStatus::Completed) {
                Transaction::query()
                    ->where('home_visit_id', $homeVisit->id)
                    ->where('type', TransactionType::Income->value)
                    ->where('category', 'home_visit')
                    ->delete();
            }

            return $homeVisit;
        });
    }

    /**
     * Calculate the total booking price from attached home_visit_service pivot rows.
     */
    public function calculateTotal(HomeVisit $homeVisit): float
    {
        $homeVisit->loadMissing('services');

        return round(
            (float) $homeVisit->services->sum(fn ($service): float => (float) $service->pivot->price),
            2
        );
    }

    /**
     * Delete a home visit record.
     */
    public function delete(HomeVisit $homeVisit): bool
    {
        return (bool) $homeVisit->delete();
    }

    /**
     * Create a single income transaction for a completed home visit when total > 0
     * and no non-deleted home_visit income transaction already exists.
     */
    private function createCompletedIncomeTransaction(
        HomeVisit $homeVisit,
        ?string $actorUserId,
        ?string $transactionDate = null,
    ): void {
        if ($actorUserId === null) {
            return;
        }

        $alreadyExists = Transaction::query()
            ->where('home_visit_id', $homeVisit->id)
            ->where('type', TransactionType::Income->value)
            ->where('category', 'home_visit')
            ->exists();

        if ($alreadyExists) {
            return;
        }

        $total = $this->calculateTotal($homeVisit);
        if ($total <= 0) {
            return;
        }

        Transaction::query()->create([
            'user_id' => $actorUserId,
            'customer_id' => $homeVisit->customer_id,
            'home_visit_id' => $homeVisit->id,
            'type' => TransactionType::Income,
            'amount' => $total,
            'payment_method' => 'cash',
            'category' => 'home_visit',
            'transaction_date' => $transactionDate ?? now()->toDateString(),
            'description' => __('ui.home_visits.auto_income_description', [
                'id' => $homeVisit->id,
                'customer' => $homeVisit->customer?->name ?? '—',
            ]),
        ]);
    }

    /**
     * Build pivot payload mapping service IDs to their current price.
     *
     * @param list<string> $serviceIds
     * @return array<string, array{price: string}>
     */
    private function buildServicePivot(array $serviceIds): array
    {
        $services = Service::query()
            ->whereIn('id', $serviceIds)
            ->get(['id', 'price']);

        $pivot = [];
        foreach ($services as $service) {
            $pivot[$service->id] = ['price' => (string) $service->price];
        }

        return $pivot;
    }
}
