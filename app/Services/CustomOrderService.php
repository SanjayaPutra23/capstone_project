<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CustomOrderStatus;
use App\Enums\ProductionReferenceType;
use App\Enums\ProductionStatus;
use App\Enums\QuotationStatus;
use App\Models\CustomOrder;
use App\Models\CustomOrderFile;
use App\Models\Production;
use App\Models\ProductionLog;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomOrderService
{
    /**
     * @return list<string>
     */
    public static function productTypeOptions(): array
    {
        return [
            'Kaos Custom (Combed 24s / 30s)',
            'Polo Shirt / Kerah Custom',
            'Jaket / Hoodie / Sweater',
            'Kemeja Seragam PDH / PDL',
            'Jersey Komunitas / Olahraga',
            'Topi & Totebag Custom',
            'Spanduk / Baliho / Media Percetakan',
        ];
    }

    /**
     * @return list<string>
     */
    public static function printingTypeOptions(): array
    {
        return [
            'Sablon Plastisol Manual',
            'Sablon Rubber / Matsui',
            'Sablon Digital DTF (Direct Transfer Film)',
            'Bordir Komputer Presisi',
            'Kombinasi Sablon & Bordir',
            'Cetak Digital Outdoor / Indoor',
            'Polos Tanpa Sablon (Konveksi Jahit)',
        ];
    }

    /**
     * @return list<string>
     */
    public static function standardSizes(): array
    {
        return ['S', 'M', 'L', 'XL', 'XXL'];
    }

    /**
     * Create a new custom order (`pending_review`) and store uploaded design files atomically.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    public function submitCustomOrder(User $customer, array $data, array $uploadedFiles = []): CustomOrder
    {
        return DB::transaction(function () use ($customer, $data, $uploadedFiles): CustomOrder {
            $cleanBreakdown = $this->cleanSizeBreakdown($data['size_breakdown'] ?? null);
            $quantity = ! empty($cleanBreakdown)
                ? array_sum($cleanBreakdown)
                : (int) $data['quantity'];

            $customOrder = CustomOrder::create([
                'user_id' => $customer->id,
                'order_code' => $this->generateUniqueOrderCode(),
                'product_type' => trim((string) $data['product_type']),
                'color' => isset($data['color']) && trim((string) $data['color']) !== ''
                    ? trim((string) $data['color'])
                    : null,
                'size_breakdown' => ! empty($cleanBreakdown) ? $cleanBreakdown : null,
                'printing_type' => isset($data['printing_type']) && trim((string) $data['printing_type']) !== ''
                    ? trim((string) $data['printing_type'])
                    : null,
                'quantity' => $quantity,
                'specification' => trim((string) $data['specification']),
                'status' => CustomOrderStatus::PENDING_REVIEW,
            ]);

            $this->storeDesignFiles($customOrder, $uploadedFiles);

            return $customOrder->load(['files', 'latestQuotation']);
        });
    }

    /**
     * Admin requests specification/design revision (`needs_revision`) and invalidates any pending quotation.
     */
    public function requestRevision(CustomOrder $customOrder, string $revisionNote): CustomOrder
    {
        return DB::transaction(function () use ($customOrder, $revisionNote): CustomOrder {
            $locked = CustomOrder::whereKey($customOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked->status, [
                CustomOrderStatus::PENDING_REVIEW,
                CustomOrderStatus::NEEDS_REVISION,
                CustomOrderStatus::QUOTED,
            ], true)) {
                throw ValidationException::withMessages([
                    'admin_revision_note' => sprintf(
                        'Permintaan revisi tidak dapat diajukan saat pesanan berada pada status "%s".',
                        $locked->status->label()
                    ),
                ]);
            }

            Quotation::where('custom_order_id', $locked->id)
                ->where('status', QuotationStatus::SENT->value)
                ->update(['status' => QuotationStatus::EXPIRED->value]);

            $locked->update([
                'admin_revision_note' => trim($revisionNote),
                'status' => CustomOrderStatus::NEEDS_REVISION,
            ]);

            return $locked->fresh(['files', 'quotations', 'latestQuotation', 'user']);
        });
    }

    /**
     * Customer submits revised specifications and/or additional design files, returning status to `pending_review`.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    public function reviseCustomOrder(CustomOrder $customOrder, array $data, array $uploadedFiles = []): CustomOrder
    {
        return DB::transaction(function () use ($customOrder, $data, $uploadedFiles): CustomOrder {
            $locked = CustomOrder::whereKey($customOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked->status, [
                CustomOrderStatus::NEEDS_REVISION,
                CustomOrderStatus::QUOTED,
            ], true)) {
                throw ValidationException::withMessages([
                    'specification' => 'Pesanan custom ini sedang tidak dalam tahap revisi atau negosiasi penawaran.',
                ]);
            }

            Quotation::where('custom_order_id', $locked->id)
                ->where('status', QuotationStatus::SENT->value)
                ->update(['status' => QuotationStatus::EXPIRED->value]);

            $cleanBreakdown = $this->cleanSizeBreakdown($data['size_breakdown'] ?? null);
            $quantity = ! empty($cleanBreakdown)
                ? array_sum($cleanBreakdown)
                : (int) $data['quantity'];

            $locked->update([
                'product_type' => trim((string) $data['product_type']),
                'color' => isset($data['color']) && trim((string) $data['color']) !== ''
                    ? trim((string) $data['color'])
                    : null,
                'size_breakdown' => ! empty($cleanBreakdown) ? $cleanBreakdown : null,
                'printing_type' => isset($data['printing_type']) && trim((string) $data['printing_type']) !== ''
                    ? trim((string) $data['printing_type'])
                    : null,
                'quantity' => $quantity,
                'specification' => trim((string) $data['specification']),
                'status' => CustomOrderStatus::PENDING_REVIEW,
            ]);

            if (! empty($uploadedFiles)) {
                $this->storeDesignFiles($locked, $uploadedFiles);
            }

            return $locked->fresh(['files', 'quotations', 'latestQuotation']);
        });
    }

    /**
     * Admin creates and sends an official price quotation (`sent`) and transitions custom order to `quoted`.
     *
     * @param  array<string, mixed>  $data
     */
    public function sendQuotation(CustomOrder $customOrder, array $data): Quotation
    {
        return DB::transaction(function () use ($customOrder, $data): Quotation {
            $locked = CustomOrder::whereKey($customOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($locked->status, [
                CustomOrderStatus::PENDING_REVIEW,
                CustomOrderStatus::NEEDS_REVISION,
                CustomOrderStatus::QUOTED,
            ], true)) {
                throw ValidationException::withMessages([
                    'estimated_cost' => sprintf(
                        'Penawaran harga tidak dapat dikirim saat pesanan berstatus "%s".',
                        $locked->status->label()
                    ),
                ]);
            }

            // Supersede any previously active SENT quotation
            Quotation::where('custom_order_id', $locked->id)
                ->where('status', QuotationStatus::SENT->value)
                ->update(['status' => QuotationStatus::EXPIRED->value]);

            $quotation = Quotation::create([
                'custom_order_id' => $locked->id,
                'estimated_cost' => $data['estimated_cost'],
                'note' => isset($data['note']) && trim((string) $data['note']) !== ''
                    ? trim((string) $data['note'])
                    : null,
                'status' => QuotationStatus::SENT,
                'valid_until' => $data['valid_until'],
            ]);

            $locked->update([
                'status' => CustomOrderStatus::QUOTED,
            ]);

            return $quotation->refresh();
        });
    }

    /**
     * Admin rejects an infeasible custom order with a clear explanation.
     */
    public function rejectCustomOrder(CustomOrder $customOrder, string $reason): CustomOrder
    {
        return DB::transaction(function () use ($customOrder, $reason): CustomOrder {
            $locked = CustomOrder::whereKey($customOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($locked->status, [
                CustomOrderStatus::IN_PRODUCTION,
                CustomOrderStatus::COMPLETED,
            ], true)) {
                throw ValidationException::withMessages([
                    'rejection_reason' => 'Pesanan custom yang sudah masuk produksi tidak dapat ditolak.',
                ]);
            }

            Quotation::where('custom_order_id', $locked->id)
                ->where('status', QuotationStatus::SENT->value)
                ->update(['status' => QuotationStatus::EXPIRED->value]);

            $locked->update([
                'admin_revision_note' => trim($reason),
                'status' => CustomOrderStatus::REJECTED,
            ]);

            return $locked->fresh(['files', 'quotations', 'latestQuotation', 'user']);
        });
    }

    /**
     * STRICT VERIFICATION GATE (SRS Section 2.4 & FR-CUST-05):
     * Transition a custom order into the Production Queue (`in_production` + `productions` + `production_logs`)
     * ONLY IF Admin has issued an active `sent` Quotation AND the owning Customer explicitly approves it
     * while `valid_until` has not expired.
     */
    public function approveQuotation(CustomOrder $customOrder, User $customer): CustomOrder
    {
        $result = DB::transaction(function () use ($customOrder, $customer): array {
            $lockedOrder = CustomOrder::whereKey($customOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($lockedOrder->user_id !== $customer->id, 403, 'Anda tidak memiliki akses pada pesanan custom ini.');

            // Verification Gate Part A: Must be reviewed & quoted by Admin
            if ($lockedOrder->status !== CustomOrderStatus::QUOTED) {
                return [
                    'ok' => false,
                    'error' => 'Pesanan custom belum dapat masuk antrean produksi karena belum memiliki penawaran harga aktif dari Admin.',
                ];
            }

            $quotation = Quotation::where('custom_order_id', $lockedOrder->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $quotation || $quotation->status !== QuotationStatus::SENT) {
                return [
                    'ok' => false,
                    'error' => 'Tidak ditemukan penawaran harga berstatus terkirim yang dapat disetujui.',
                ];
            }

            // Validity Gate: Check `valid_until` expiration date
            if ($quotation->valid_until !== null && $quotation->valid_until->copy()->endOfDay()->isPast()) {
                $quotation->update([
                    'status' => QuotationStatus::EXPIRED,
                ]);

                return [
                    'ok' => false,
                    'error' => sprintf(
                        'Masa berlaku penawaran harga ini telah berakhir pada %s. Silakan ajukan revisi atau hubungi Admin untuk pembaruan penawaran.',
                        $quotation->valid_until->format('d M Y')
                    ),
                ];
            }

            // Verification Gate Part B: Customer approval met -> atomic transition to Production Queue
            $quotation->update([
                'status' => QuotationStatus::APPROVED,
                'approved_at' => now(),
            ]);

            $lockedOrder->update([
                'status' => CustomOrderStatus::IN_PRODUCTION,
            ]);

            $existingProduction = Production::where('reference_type', ProductionReferenceType::CUSTOM_ORDER->value)
                ->where('reference_id', $lockedOrder->id)
                ->lockForUpdate()
                ->first();

            if (! $existingProduction) {
                $production = Production::create([
                    'reference_type' => ProductionReferenceType::CUSTOM_ORDER->value,
                    'reference_id' => $lockedOrder->id,
                    'priority' => 'normal',
                    'status' => ProductionStatus::QUEUED->value,
                ]);

                ProductionLog::create([
                    'production_id' => $production->id,
                    'step' => ProductionStatus::QUEUED->value,
                    'note' => sprintf(
                        'Penawaran harga (Rp %s) disetujui pelanggan. Pesanan custom %s lolos verifikasi dan masuk antrean produksi workshop.',
                        number_format((float) $quotation->estimated_cost, 0, ',', '.'),
                        $lockedOrder->order_code
                    ),
                    'updated_by' => $customer->id,
                ]);
            }

            return [
                'ok' => true,
                'order' => $lockedOrder->fresh(['files', 'quotations', 'latestQuotation', 'productions.logs']),
            ];
        });

        if (! $result['ok']) {
            throw ValidationException::withMessages([
                'quotation' => $result['error'],
            ]);
        }

        /** @var CustomOrder $approvedOrder */
        $approvedOrder = $result['order'];

        return $approvedOrder;
    }

    /**
     * Customer declines/cancels the quotation WITHOUT creating any production queue entry.
     */
    public function rejectQuotation(CustomOrder $customOrder, User $customer, ?string $customerNote = null): CustomOrder
    {
        return DB::transaction(function () use ($customOrder, $customer, $customerNote): CustomOrder {
            $lockedOrder = CustomOrder::whereKey($customOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($lockedOrder->user_id !== $customer->id, 403, 'Anda tidak memiliki akses pada pesanan custom ini.');

            if ($lockedOrder->status !== CustomOrderStatus::QUOTED) {
                throw ValidationException::withMessages([
                    'quotation' => 'Hanya penawaran harga yang sedang aktif yang dapat ditolak atau dibatalkan.',
                ]);
            }

            $quotation = Quotation::where('custom_order_id', $lockedOrder->id)
                ->where('status', QuotationStatus::SENT->value)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($quotation) {
                $updatedNote = $quotation->note;
                if ($customerNote !== null && trim($customerNote) !== '') {
                    $updatedNote = trim(($updatedNote ? $updatedNote."\n" : '').'[Catatan Penolakan Pelanggan]: '.trim($customerNote));
                }

                $quotation->update([
                    'status' => QuotationStatus::REJECTED,
                    'note' => $updatedNote,
                ]);
            }

            $lockedOrder->update([
                'status' => CustomOrderStatus::CANCELLED,
            ]);

            return $lockedOrder->fresh(['files', 'quotations', 'latestQuotation']);
        });
    }

    /**
     * @param  mixed  $rawBreakdown
     * @return array<string, int>
     */
    private function cleanSizeBreakdown(mixed $rawBreakdown): array
    {
        if (! is_array($rawBreakdown)) {
            return [];
        }

        $cleaned = [];
        foreach ($rawBreakdown as $size => $qty) {
            $label = strtoupper(trim((string) $size));
            $intQty = (int) $qty;
            if ($label !== '' && $intQty > 0) {
                $cleaned[$label] = $intQty;
            }
        }

        return $cleaned;
    }

    /**
     * @param  array<int, UploadedFile>  $uploadedFiles
     */
    private function storeDesignFiles(CustomOrder $customOrder, array $uploadedFiles): void
    {
        foreach ($uploadedFiles as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $storedPath = $file->store('custom-orders/'.$customOrder->id, 'public');
            $originalName = basename($file->getClientOriginalName());
            $mimeOrExt = $file->getClientMimeType() ?: strtolower($file->getClientOriginalExtension());

            CustomOrderFile::create([
                'custom_order_id' => $customOrder->id,
                'file_name' => $originalName !== '' ? Str::limit($originalName, 240, '') : basename($storedPath),
                'file_path' => $storedPath,
                'file_type' => Str::limit($mimeOrExt, 100, ''),
                'file_size' => $file->getSize() ?: null,
            ]);
        }
    }

    private function generateUniqueOrderCode(): string
    {
        $datePart = now()->format('Ymd');

        do {
            $candidate = sprintf('CST-%s-%s', $datePart, strtoupper(Str::random(5)));
        } while (CustomOrder::where('order_code', $candidate)->exists());

        return $candidate;
    }
}
