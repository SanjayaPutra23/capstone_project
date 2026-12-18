<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ProductionReferenceType;
use App\Enums\ProductionStatus;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Production;
use App\Models\ProductionCost;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;

class ProductionCostService
{
    /**
     * @return array{
     *     total_productions: int,
     *     recorded_count: int,
     *     unrecorded_count: int,
     *     sum_material_cost: float,
     *     sum_labor_cost: float,
     *     sum_other_cost: float,
     *     sum_total_cost: float
     * }
     */
    public function getCostSummary(): array
    {
        $totalProductions = Production::count();
        $recordedCount = Production::whereHas('cost')->count();

        $aggregates = ProductionCost::query()
            ->selectRaw('
                COALESCE(SUM(material_cost), 0) as sum_material_cost,
                COALESCE(SUM(labor_cost), 0) as sum_labor_cost,
                COALESCE(SUM(other_cost), 0) as sum_other_cost,
                COALESCE(SUM(total_cost), 0) as sum_total_cost
            ')
            ->first();

        return [
            'total_productions' => $totalProductions,
            'recorded_count' => $recordedCount,
            'unrecorded_count' => max(0, $totalProductions - $recordedCount),
            'sum_material_cost' => (float) ($aggregates?->sum_material_cost ?? 0),
            'sum_labor_cost' => (float) ($aggregates?->sum_labor_cost ?? 0),
            'sum_other_cost' => (float) ($aggregates?->sum_other_cost ?? 0),
            'sum_total_cost' => (float) ($aggregates?->sum_total_cost ?? 0),
        ];
    }

    public function paginateProductionsWithCosts(
        ?string $costFilter = null,
        ?string $productionStatus = null,
        string $search = '',
        int $perPage = 15
    ): LengthAwarePaginator {
        $query = Production::query()
            ->with([
                'cost',
                'reference' => function (MorphTo $morphTo): void {
                    $morphTo->morphWith([
                        CustomOrder::class => ['user:id,name,email', 'latestQuotation'],
                        Order::class => ['user:id,name,email', 'items.variant.product'],
                    ]);
                },
            ]);

        if ($costFilter === 'recorded') {
            $query->whereHas('cost');
        } elseif ($costFilter === 'unrecorded') {
            $query->whereDoesntHave('cost');
        }

        if (is_string($productionStatus) && in_array($productionStatus, ProductionStatus::values(), true)) {
            $query->where('status', $productionStatus);
        }

        $trimmed = trim($search);
        if ($trimmed !== '') {
            $matchingCustomIds = CustomOrder::query()
                ->where('order_code', 'ilike', '%'.$trimmed.'%')
                ->orWhere('product_type', 'ilike', '%'.$trimmed.'%')
                ->select('id');

            $matchingOrderIds = Order::query()
                ->where('order_code', 'ilike', '%'.$trimmed.'%')
                ->select('id');

            $query->where(function (Builder $sub) use ($trimmed, $matchingCustomIds, $matchingOrderIds): void {
                if (ctype_digit(ltrim($trimmed, '#'))) {
                    $sub->orWhere('id', (int) ltrim($trimmed, '#'));
                }

                $sub->orWhere(function (Builder $cq) use ($matchingCustomIds): void {
                    $cq->where('reference_type', ProductionReferenceType::CUSTOM_ORDER->value)
                        ->whereIn('reference_id', $matchingCustomIds);
                });

                $sub->orWhere(function (Builder $oq) use ($matchingOrderIds): void {
                    $oq->where('reference_type', ProductionReferenceType::ORDER->value)
                        ->whereIn('reference_id', $matchingOrderIds);
                });
            });
        }

        return $query
            ->orderByRaw('CASE WHEN EXISTS (SELECT 1 FROM production_costs WHERE production_costs.production_id = productions.id) THEN 1 ELSE 0 END')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Atomically create or update the ProductionCost record for a Production,
     * strictly calculating `total_cost = material_cost + labor_cost + other_cost` server-side.
     *
     * @param  array<string, mixed>  $data
     */
    public function saveForProduction(Production $production, array $data): ProductionCost
    {
        return DB::transaction(function () use ($production, $data): ProductionCost {
            $lockedProduction = Production::whereKey($production->id)
                ->lockForUpdate()
                ->firstOrFail();

            $materialCost = round(max(0.0, (float) ($data['material_cost'] ?? 0)), 2);
            $laborCost = round(max(0.0, (float) ($data['labor_cost'] ?? 0)), 2);
            $otherCost = round(max(0.0, (float) ($data['other_cost'] ?? 0)), 2);
            $totalCost = round($materialCost + $laborCost + $otherCost, 2);

            $note = isset($data['note']) && trim((string) $data['note']) !== ''
                ? trim((string) $data['note'])
                : null;

            $existingCost = ProductionCost::where('production_id', $lockedProduction->id)
                ->lockForUpdate()
                ->first();

            if ($existingCost) {
                $existingCost->update([
                    'material_cost' => $materialCost,
                    'labor_cost' => $laborCost,
                    'other_cost' => $otherCost,
                    'total_cost' => $totalCost,
                    'note' => $note,
                ]);

                // Ensure strict 1:1 cost record integrity per production
                ProductionCost::where('production_id', $lockedProduction->id)
                    ->where('id', '!=', $existingCost->id)
                    ->delete();

                return $existingCost->refresh();
            }

            return ProductionCost::create([
                'production_id' => $lockedProduction->id,
                'material_cost' => $materialCost,
                'labor_cost' => $laborCost,
                'other_cost' => $otherCost,
                'total_cost' => $totalCost,
                'note' => $note,
            ]);
        });
    }

    /**
     * Resolve associated order revenue for Admin margin comparison on a Production ticket.
     */
    public function resolveReferenceRevenue(Production $production): float
    {
        $ref = $production->reference;

        if ($ref instanceof CustomOrder) {
            $ref->loadMissing('latestQuotation');

            return (float) ($ref->latestQuotation?->estimated_cost ?? 0);
        }

        if ($ref instanceof Order) {
            return (float) $ref->total_amount;
        }

        return 0.0;
    }
}
