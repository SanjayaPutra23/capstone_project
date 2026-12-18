<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CustomOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\ProductionReferenceType;
use App\Enums\ProductionStatus;
use App\Enums\QcResult;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Production;
use App\Models\ProductionLog;
use App\Models\QualityControl;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductionService
{
    /**
     * @return array<string, string>
     */
    public static function priorityOptions(): array
    {
        return [
            'low' => 'Rendah',
            'normal' => 'Normal',
            'high' => 'Tinggi',
            'urgent' => 'Mendesak',
        ];
    }

    public static function priorityLabel(string $priority): string
    {
        return self::priorityOptions()[strtolower($priority)] ?? ucfirst($priority);
    }

    /**
     * Active/rework stages selectable via stage progression (excluding `completed`, which requires Passed QC).
     *
     * @return list<ProductionStatus>
     */
    public static function operationalStages(): array
    {
        return [
            ProductionStatus::QUEUED,
            ProductionStatus::CUTTING,
            ProductionStatus::PRINTING_EMBROIDERY,
            ProductionStatus::SEWING_FINISHING,
            ProductionStatus::QC,
            ProductionStatus::REVISION,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function getWorkshopStats(): array
    {
        $statusCounts = DB::table('productions')
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $inProgressCount = (int) ($statusCounts[ProductionStatus::CUTTING->value] ?? 0)
            + (int) ($statusCounts[ProductionStatus::PRINTING_EMBROIDERY->value] ?? 0)
            + (int) ($statusCounts[ProductionStatus::SEWING_FINISHING->value] ?? 0);

        return [
            'total_count' => (int) $statusCounts->sum(),
            'queued_count' => (int) ($statusCounts[ProductionStatus::QUEUED->value] ?? 0),
            'in_progress_count' => $inProgressCount,
            'revision_count' => (int) ($statusCounts[ProductionStatus::REVISION->value] ?? 0),
            'qc_count' => (int) ($statusCounts[ProductionStatus::QC->value] ?? 0),
            'completed_count' => (int) ($statusCounts[ProductionStatus::COMPLETED->value] ?? 0),
        ];
    }

    /**
     * Paginate productions for Production Staff with STRICT financial isolation (no quotations, payments, prices, or costs loaded).
     */
    public function paginateForStaff(
        ?string $status = null,
        string $search = '',
        ?string $group = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        $query = Production::query()
            ->select([
                'id',
                'reference_type',
                'reference_id',
                'priority',
                'due_date',
                'start_date',
                'end_date',
                'status',
                'created_at',
                'updated_at',
            ])
            ->with([
                'latestQualityControl.checker:id,name',
                'reference' => function (MorphTo $morphTo): void {
                    $morphTo->morphWith([
                        CustomOrder::class => ['user:id,name', 'files'],
                        Order::class => [
                            'user:id,name',
                            'items:id,order_id,variant_id,quantity',
                            'items.variant:id,product_id,size,color',
                            'items.variant.product:id,name,slug',
                        ],
                    ]);
                },
            ]);

        $this->applyFilters($query, $status, $search, $group);
        $this->applyWorkshopOrdering($query);

        $paginator = $query->paginate($perPage)->withQueryString();

        $paginator->getCollection()->each(function (Production $production): void {
            $this->stripFinancialAttributes($production);
        });

        return $paginator;
    }

    /**
     * Load a single Production detail for Production Staff with zero financial columns or relationships.
     */
    public function loadForStaff(Production $production): Production
    {
        $production->load([
            'logs' => fn ($q) => $q->with('updater:id,name')->latest('id'),
            'qualityControls' => fn ($q) => $q->with('checker:id,name')->latest('id'),
            'latestQualityControl.checker:id,name',
            'reference' => function (MorphTo $morphTo): void {
                $morphTo->morphWith([
                    CustomOrder::class => ['user:id,name', 'files'],
                    Order::class => [
                        'user:id,name',
                        'items:id,order_id,variant_id,quantity',
                        'items.variant:id,product_id,size,color',
                        'items.variant.product:id,name,slug',
                    ],
                ]);
            },
        ]);

        $this->stripFinancialAttributes($production);

        return $production;
    }

    /**
     * Paginate productions for Owner/Admin monitoring.
     */
    public function paginateForAdmin(
        ?string $status = null,
        string $search = '',
        ?string $priority = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        $query = Production::query()
            ->with([
                'latestQualityControl.checker:id,name',
                'reference' => function (MorphTo $morphTo): void {
                    $morphTo->morphWith([
                        CustomOrder::class => ['user:id,name,email', 'files', 'latestQuotation'],
                        Order::class => ['user:id,name,email', 'items.variant.product'],
                    ]);
                },
            ]);

        $this->applyFilters($query, $status, $search, null);

        if (is_string($priority) && array_key_exists($priority, self::priorityOptions())) {
            $query->where('priority', $priority);
        }

        $this->applyWorkshopOrdering($query);

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Load full Production detail for Owner/Admin monitoring.
     */
    public function loadForAdmin(Production $production): Production
    {
        return $production->load([
            'cost',
            'logs' => fn ($q) => $q->with('updater:id,name')->latest('id'),
            'qualityControls' => fn ($q) => $q->with('checker:id,name')->latest('id'),
            'latestQualityControl.checker:id,name',
            'reference' => function (MorphTo $morphTo): void {
                $morphTo->morphWith([
                    CustomOrder::class => ['user:id,name,email,phone', 'files', 'latestQuotation'],
                    Order::class => ['user:id,name,email,phone', 'items.variant.product'],
                ]);
            },
        ]);
    }

    /**
     * Build a uniform, non-financial operational brief for a Production item.
     *
     * @return array{
     *     order_code: string,
     *     type_label: string,
     *     customer_name: string,
     *     product_title: string,
     *     quantity: int,
     *     color: string,
     *     printing_type: string,
     *     size_breakdown: array<string, int>,
     *     specification: string,
     *     files: Collection<int, \App\Models\CustomOrderFile>,
     *     items: list<array{name: string, size: string, color: string, quantity: int}>
     * }
     */
    public function buildOperationalBrief(Production $production, bool $forStaff = true): array
    {
        $ref = $production->reference;

        if ($ref instanceof CustomOrder) {
            return [
                'order_code' => $ref->order_code,
                'type_label' => 'Pesanan Custom',
                'customer_name' => $ref->user?->name ?? 'Pelanggan',
                'product_title' => $ref->product_type,
                'quantity' => (int) $ref->quantity,
                'color' => $ref->color ?: '-',
                'printing_type' => $ref->printing_type ?: '-',
                'size_breakdown' => is_array($ref->size_breakdown) ? $ref->size_breakdown : [],
                'specification' => $forStaff
                    ? self::sanitizeTextForStaff($ref->specification)
                    : (string) $ref->specification,
                'files' => $ref->relationLoaded('files') ? $ref->files : collect(),
                'items' => [],
            ];
        }

        if ($ref instanceof Order) {
            $itemsList = [];
            $totalQty = 0;

            foreach ($ref->items as $orderItem) {
                $qty = (int) $orderItem->quantity;
                $totalQty += $qty;
                $itemsList[] = [
                    'name' => $orderItem->variant?->product?->name ?? 'Produk Ready Stock',
                    'size' => $orderItem->variant?->size ?? '-',
                    'color' => $orderItem->variant?->color ?? '-',
                    'quantity' => $qty,
                ];
            }

            $firstTitle = ! empty($itemsList)
                ? $itemsList[0]['name'].(count($itemsList) > 1 ? ' (+'.(count($itemsList) - 1).' varian)' : '')
                : 'Pesanan Ready Stock';

            return [
                'order_code' => $ref->order_code,
                'type_label' => 'Pesanan Ready Stock',
                'customer_name' => $ref->user?->name ?? 'Pelanggan',
                'product_title' => $firstTitle,
                'quantity' => $totalQty,
                'color' => ! empty($itemsList) ? $itemsList[0]['color'] : '-',
                'printing_type' => 'Ready Stock / Finishing',
                'size_breakdown' => [],
                'specification' => $forStaff
                    ? self::sanitizeTextForStaff($ref->notes ?: 'Penyiapan & pemeriksaan kualitas pesanan ready stock.')
                    : (string) ($ref->notes ?: 'Penyiapan & pemeriksaan kualitas pesanan ready stock.'),
                'files' => collect(),
                'items' => $itemsList,
            ];
        }

        return [
            'order_code' => 'PRD-'.$production->id,
            'type_label' => $production->reference_type->label(),
            'customer_name' => '-',
            'product_title' => 'Pekerjaan Produksi #'.$production->id,
            'quantity' => 0,
            'color' => '-',
            'printing_type' => '-',
            'size_breakdown' => [],
            'specification' => '-',
            'files' => collect(),
            'items' => [],
        ];
    }

    /**
     * Defense-in-depth sanitizer ensuring free-text notes never render currency strings in Staff views.
     */
    public static function sanitizeTextForStaff(?string $text): string
    {
        if ($text === null || trim($text) === '') {
            return '-';
        }

        $sanitized = preg_replace('/\b(?:Rp\.?|IDR)\s*[\d.,]+/iu', '[Info Harga Disembunyikan]', $text);

        return trim((string) ($sanitized ?? $text));
    }

    /**
     * Atomically update production stage (and schedule metadata if Admin) with row-level lock and audit log.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateStage(Production $production, array $data, User $actor): Production
    {
        return DB::transaction(function () use ($production, $data, $actor): Production {
            $locked = Production::whereKey($production->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === ProductionStatus::COMPLETED) {
                throw ValidationException::withMessages([
                    'status' => 'Pekerjaan produksi ini sudah selesai dan lolos QC sehingga tahapannya tidak dapat diubah.',
                ]);
            }

            $nextStatus = isset($data['status'])
                ? ProductionStatus::from((string) $data['status'])
                : $locked->status;

            if ($nextStatus === ProductionStatus::COMPLETED) {
                throw ValidationException::withMessages([
                    'status' => 'Penyelesaian akhir produksi wajib melalui formulir Pemeriksaan Kualitas (QC).',
                ]);
            }

            $updates = [
                'status' => $nextStatus,
            ];

            if ($locked->start_date === null && $nextStatus !== ProductionStatus::QUEUED) {
                $updates['start_date'] = now()->toDateString();
            }

            $scheduleChanges = [];
            if ($actor->isAdmin()) {
                if (! empty($data['priority']) && array_key_exists((string) $data['priority'], self::priorityOptions())) {
                    if ($locked->priority !== $data['priority']) {
                        $updates['priority'] = (string) $data['priority'];
                        $scheduleChanges[] = 'Prioritas: '.self::priorityLabel((string) $data['priority']);
                    }
                }

                if (array_key_exists('due_date', $data)) {
                    $newDueDate = ! empty($data['due_date']) ? (string) $data['due_date'] : null;
                    $currentDueDate = $locked->due_date?->toDateString();
                    if ($currentDueDate !== $newDueDate) {
                        $updates['due_date'] = $newDueDate;
                        $scheduleChanges[] = 'Target selesai: '.($newDueDate ?: 'Tidak ditentukan');
                    }
                }
            }

            $previousStatus = $locked->status;
            $locked->update($updates);

            $rawNote = isset($data['note']) && trim((string) $data['note']) !== ''
                ? trim((string) $data['note'])
                : sprintf(
                    'Tahapan diperbarui dari "%s" ke "%s".',
                    $previousStatus->label(),
                    $nextStatus->label()
                );

            if (! empty($scheduleChanges)) {
                $rawNote .= ' ('.implode(', ', $scheduleChanges).')';
            }

            ProductionLog::create([
                'production_id' => $locked->id,
                'step' => $nextStatus->value,
                'note' => $rawNote,
                'updated_by' => $actor->id,
            ]);

            return $locked->refresh();
        });
    }

    /**
     * Atomically record a Quality Control check (`passed` or `failed`), driving either the
     * `revision` defect/rework loop or `completed` finalization + parent order status sync.
     *
     * @param  array<string, mixed>  $data
     */
    public function recordQualityControl(Production $production, array $data, User $actor): QualityControl
    {
        return DB::transaction(function () use ($production, $data, $actor): QualityControl {
            $locked = Production::whereKey($production->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === ProductionStatus::COMPLETED) {
                throw ValidationException::withMessages([
                    'result' => 'Pekerjaan produksi ini sudah berstatus Selesai dan telah lolos QC.',
                ]);
            }

            $passedQty = (int) ($data['passed_qty'] ?? 0);
            $failedQty = (int) ($data['failed_qty'] ?? 0);
            $qcResult = $data['result'] instanceof QcResult
                ? $data['result']
                : QcResult::from((string) $data['result']);

            if ($passedQty < 0 || $failedQty < 0 || ($passedQty + $failedQty) < 1) {
                throw ValidationException::withMessages([
                    'passed_qty' => 'Kuantitas pemeriksaan QC tidak valid (minimal 1 unit diperiksa).',
                ]);
            }

            if ($qcResult === QcResult::PASSED && $passedQty < 1) {
                throw ValidationException::withMessages([
                    'passed_qty' => 'Jumlah lolos QC minimal 1 pcs untuk hasil Lolos QC.',
                ]);
            }

            if ($qcResult === QcResult::FAILED && $failedQty < 1) {
                throw ValidationException::withMessages([
                    'failed_qty' => 'Jumlah cacat/gagal minimal 1 pcs untuk hasil Tidak Lolos QC.',
                ]);
            }

            $cleanNote = isset($data['note']) && trim((string) $data['note']) !== ''
                ? trim((string) $data['note'])
                : null;

            $qc = QualityControl::create([
                'production_id' => $locked->id,
                'passed_qty' => $passedQty,
                'failed_qty' => $failedQty,
                'result' => $qcResult,
                'note' => $cleanNote,
                'checked_by' => $actor->id,
                'checked_at' => now(),
            ]);

            $startDate = $locked->start_date?->toDateString() ?? now()->toDateString();

            if ($qcResult === QcResult::FAILED) {
                $locked->update([
                    'start_date' => $startDate,
                    'status' => ProductionStatus::REVISION,
                ]);

                ProductionLog::create([
                    'production_id' => $locked->id,
                    'step' => ProductionStatus::REVISION->value,
                    'note' => sprintf(
                        'Tidak Lolos QC (Lolos: %d pcs, Cacat/Revisi: %d pcs). %s',
                        $passedQty,
                        $failedQty,
                        $cleanNote ?: 'Dikembalikan ke lini produksi untuk perbaikan ulang.'
                    ),
                    'updated_by' => $actor->id,
                ]);
            } else {
                $locked->update([
                    'start_date' => $startDate,
                    'end_date' => $locked->end_date?->toDateString() ?? now()->toDateString(),
                    'status' => ProductionStatus::COMPLETED,
                ]);

                ProductionLog::create([
                    'production_id' => $locked->id,
                    'step' => ProductionStatus::COMPLETED->value,
                    'note' => sprintf(
                        'Lolos QC Akhir (Lolos: %d pcs, Cacat: %d pcs). %s',
                        $passedQty,
                        $failedQty,
                        $cleanNote ?: 'Produksi dinyatakan selesai dan siap diserahkan ke pelanggan.'
                    ),
                    'updated_by' => $actor->id,
                ]);

                $this->syncParentOrderUponCompletion($locked);
            }

            return $qc->refresh();
        });
    }

    private function syncParentOrderUponCompletion(Production $production): void
    {
        if ($production->reference_type === ProductionReferenceType::CUSTOM_ORDER) {
            $customOrder = CustomOrder::whereKey($production->reference_id)
                ->lockForUpdate()
                ->first();

            if ($customOrder && $customOrder->status !== CustomOrderStatus::COMPLETED) {
                $customOrder->update([
                    'status' => CustomOrderStatus::COMPLETED,
                ]);
            }

            return;
        }

        if ($production->reference_type === ProductionReferenceType::ORDER) {
            $order = Order::whereKey($production->reference_id)
                ->lockForUpdate()
                ->first();

            if ($order && $order->status === OrderStatus::PROCESSING) {
                $order->update([
                    'status' => OrderStatus::READY_FOR_PICKUP,
                ]);
            }
        }
    }

    private function applyFilters(Builder $query, ?string $status, string $search, ?string $group): void
    {
        if (is_string($status) && in_array($status, ProductionStatus::values(), true)) {
            $query->where('status', $status);
        } elseif ($group === 'active') {
            $query->whereIn('status', [
                ProductionStatus::CUTTING->value,
                ProductionStatus::PRINTING_EMBROIDERY->value,
                ProductionStatus::SEWING_FINISHING->value,
                ProductionStatus::REVISION->value,
            ]);
        } elseif ($group === 'qc') {
            $query->whereIn('status', [
                ProductionStatus::QC->value,
                ProductionStatus::REVISION->value,
            ]);
        }

        $trimmed = trim($search);
        if ($trimmed !== '') {
            $matchingCustomIds = CustomOrder::query()
                ->where('order_code', 'ilike', '%'.$trimmed.'%')
                ->orWhere('product_type', 'ilike', '%'.$trimmed.'%')
                ->orWhere('printing_type', 'ilike', '%'.$trimmed.'%')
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
    }

    private function applyWorkshopOrdering(Builder $query): void
    {
        $query->orderByRaw("
            CASE
                WHEN status = 'revision' THEN 0
                WHEN status = 'qc' THEN 1
                WHEN status IN ('cutting', 'printing_embroidery', 'sewing_finishing') THEN 2
                WHEN status = 'queued' THEN 3
                ELSE 4
            END
        ")
            ->orderByRaw("
            CASE
                WHEN priority = 'urgent' THEN 0
                WHEN priority = 'high' THEN 1
                WHEN priority = 'normal' THEN 2
                ELSE 3
            END
        ")
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->latest('id');
    }

    private function stripFinancialAttributes(Production $production): void
    {
        $production->unsetRelation('cost');
        $production->unsetRelation('costs');

        $ref = $production->reference;
        if ($ref instanceof CustomOrder) {
            $ref->unsetRelation('quotations');
            $ref->unsetRelation('latestQuotation');
        } elseif ($ref instanceof Order) {
            $ref->makeHidden(['total_amount']);
            $ref->unsetRelation('payments');
            $ref->unsetRelation('latestPayment');
        }
    }
}
