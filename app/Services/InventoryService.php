<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InventoryMovementType;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    /**
     * Create a new master inventory item and record initial stock movement if stock > 0.
     *
     * @param  array<string, mixed>  $data
     */
    public function createInventory(array $data, ?int $actorId = null): Inventory
    {
        return DB::transaction(function () use ($data, $actorId): Inventory {
            $initialStock = (int) ($data['stock'] ?? 0);

            $inventory = Inventory::create([
                'name' => $data['name'],
                'category' => $data['category'],
                'unit' => $data['unit'],
                'stock' => $initialStock,
                'min_stock' => (int) ($data['min_stock'] ?? 5),
                'price' => $data['price'] ?? 0,
            ]);

            if ($initialStock > 0) {
                InventoryMovement::create([
                    'inventory_id' => $inventory->id,
                    'type' => InventoryMovementType::IN->value,
                    'quantity' => $initialStock,
                    'note' => ! empty($data['note'])
                        ? (string) $data['note']
                        : 'Saldo stok awal item inventaris',
                    'created_by' => $actorId,
                ]);
            }

            return $inventory;
        });
    }

    /**
     * Update master inventory metadata (name, category, unit, min_stock, price).
     *
     * @param  array<string, mixed>  $data
     */
    public function updateInventory(Inventory $inventory, array $data): Inventory
    {
        return DB::transaction(function () use ($inventory, $data): Inventory {
            $inventory->update([
                'name' => $data['name'],
                'category' => $data['category'],
                'unit' => $data['unit'],
                'min_stock' => (int) $data['min_stock'],
                'price' => $data['price'],
            ]);

            return $inventory->refresh();
        });
    }

    /**
     * Atomically adjust inventory stock (`in` or `out`) using row-level locking,
     * synchronize linked product variants, and write an immutable movement audit record.
     */
    public function adjustStock(
        int $inventoryId,
        InventoryMovementType|string $type,
        int $quantity,
        ?string $note = null,
        ?int $actorId = null,
        ?string $referenceType = null,
        ?int $referenceId = null
    ): Inventory {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah penyesuaian stok harus lebih dari 0.',
            ]);
        }

        $movementType = $type instanceof InventoryMovementType
            ? $type
            : InventoryMovementType::from($type);

        return DB::transaction(function () use (
            $inventoryId,
            $movementType,
            $quantity,
            $note,
            $actorId,
            $referenceType,
            $referenceId
        ): Inventory {
            $inventory = Inventory::whereKey($inventoryId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($movementType === InventoryMovementType::OUT) {
                if ($inventory->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => sprintf(
                            'Stok inventaris "%s" tidak mencukupi (tersedia: %d %s, diminta: %d %s).',
                            $inventory->name,
                            $inventory->stock,
                            $inventory->unit,
                            $quantity,
                            $inventory->unit
                        ),
                    ]);
                }

                $newStock = $inventory->stock - $quantity;
            } else {
                $newStock = $inventory->stock + $quantity;
            }

            $inventory->update([
                'stock' => $newStock,
            ]);

            // Keep any linked ready-stock ProductVariant rows synchronized
            ProductVariant::where('inventory_id', $inventory->id)
                ->update(['stock' => $newStock]);

            InventoryMovement::create([
                'inventory_id' => $inventory->id,
                'type' => $movementType->value,
                'quantity' => $quantity,
                'note' => $note ?: ($movementType === InventoryMovementType::IN
                    ? 'Penambahan stok manual gudang'
                    : 'Pengeluaran stok manual gudang'),
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'created_by' => $actorId,
            ]);

            return $inventory->refresh();
        });
    }

    public function deleteInventory(Inventory $inventory): void
    {
        DB::transaction(function () use ($inventory): void {
            $inventory->delete();
        });
    }
}
