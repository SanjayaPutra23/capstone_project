<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InventoryCategory;
use App\Enums\InventoryMovementType;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CatalogService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createCategory(array $data): Category
    {
        return DB::transaction(function () use ($data): Category {
            $slug = ! empty($data['slug']) ? Str::slug((string) $data['slug']) : Str::slug((string) $data['name']);

            return Category::create([
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateCategory(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data): Category {
            $slug = ! empty($data['slug']) ? Str::slug((string) $data['slug']) : Str::slug((string) $data['name']);

            $category->update([
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
            ]);

            return $category->refresh();
        });
    }

    public function deleteCategory(Category $category): void
    {
        if ($category->products()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Kategori tidak dapat dihapus karena masih memiliki produk terdaftar.',
            ]);
        }

        $category->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data, ?UploadedFile $primaryImage = null): Product
    {
        return DB::transaction(function () use ($data, $primaryImage): Product {
            $product = Product::create([
                'category_id' => (int) $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'base_price' => $data['base_price'],
                'status' => $data['status'] ?? ProductStatus::ACTIVE->value,
            ]);

            if ($primaryImage !== null) {
                $path = $primaryImage->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_primary' => true,
                ]);
            }

            return $product;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateProduct(Product $product, array $data, ?UploadedFile $primaryImage = null): Product
    {
        return DB::transaction(function () use ($product, $data, $primaryImage): Product {
            $product->update([
                'category_id' => (int) $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'base_price' => $data['base_price'],
                'status' => $data['status'] ?? $product->status->value,
            ]);

            if ($primaryImage !== null) {
                $existingPrimary = $product->images()->where('is_primary', true)->first();
                if ($existingPrimary !== null) {
                    $this->deleteStoredFile($existingPrimary->image);
                    $existingPrimary->delete();
                }

                $path = $primaryImage->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_primary' => true,
                ]);
            }

            return $product->refresh();
        });
    }

    public function toggleProductStatus(Product $product): Product
    {
        $nextStatus = $product->status === ProductStatus::ACTIVE
            ? ProductStatus::INACTIVE
            : ProductStatus::ACTIVE;

        $product->update(['status' => $nextStatus->value]);

        return $product->refresh();
    }

    public function deleteProduct(Product $product): void
    {
        $hasOrders = $product->variants()->whereHas('orderItems')->exists();
        if ($hasOrders) {
            throw ValidationException::withMessages([
                'product' => 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat pesanan. Nonaktifkan status produk sebagai gantinya.',
            ]);
        }

        DB::transaction(function () use ($product): void {
            foreach ($product->images as $image) {
                $this->deleteStoredFile($image->image);
            }
            $product->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function addVariant(Product $product, array $data, ?int $actorId = null): ProductVariant
    {
        return DB::transaction(function () use ($product, $data, $actorId): ProductVariant {
            $duplicate = $product->variants()
                ->where('size', $data['size'])
                ->where('color', $data['color'])
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'size' => 'Kombinasi ukuran dan warna tersebut sudah terdaftar pada produk ini.',
                ]);
            }

            $inventoryId = ! empty($data['inventory_id']) ? (int) $data['inventory_id'] : null;
            $stock = (int) $data['stock'];

            if ($inventoryId !== null) {
                $inventory = Inventory::whereKey($inventoryId)->lockForUpdate()->firstOrFail();
                $stock = $inventory->stock;
            } elseif (! empty($data['auto_create_inventory'])) {
                $inventory = Inventory::create([
                    'name' => sprintf('%s (%s - %s)', $product->name, $data['color'], $data['size']),
                    'category' => InventoryCategory::PRODUK_JADI->value,
                    'unit' => 'pcs',
                    'stock' => $stock,
                    'min_stock' => 5,
                    'price' => $data['price'],
                ]);

                if ($stock > 0) {
                    InventoryMovement::create([
                        'inventory_id' => $inventory->id,
                        'type' => InventoryMovementType::IN->value,
                        'quantity' => $stock,
                        'note' => 'Stok awal varian produk jadi '.$product->name,
                        'created_by' => $actorId,
                    ]);
                }

                $inventoryId = $inventory->id;
            }

            return ProductVariant::create([
                'product_id' => $product->id,
                'size' => $data['size'],
                'color' => $data['color'],
                'stock' => $stock,
                'price' => $data['price'],
                'inventory_id' => $inventoryId,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateVariant(ProductVariant $variant, array $data, ?int $actorId = null): ProductVariant
    {
        return DB::transaction(function () use ($variant, $data, $actorId): ProductVariant {
            $duplicate = ProductVariant::where('product_id', $variant->product_id)
                ->where('id', '!=', $variant->id)
                ->where('size', $data['size'])
                ->where('color', $data['color'])
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'size' => 'Kombinasi ukuran dan warna tersebut sudah digunakan pada varian lain.',
                ]);
            }

            $inventoryId = ! empty($data['inventory_id']) ? (int) $data['inventory_id'] : null;
            $newStock = (int) $data['stock'];

            if ($inventoryId !== null) {
                $inventory = Inventory::whereKey($inventoryId)->lockForUpdate()->firstOrFail();
                $delta = $newStock - $inventory->stock;

                if ($delta !== 0) {
                    $inventory->update(['stock' => $newStock]);
                    InventoryMovement::create([
                        'inventory_id' => $inventory->id,
                        'type' => $delta > 0 ? InventoryMovementType::IN->value : InventoryMovementType::OUT->value,
                        'quantity' => abs($delta),
                        'note' => 'Sinkronisasi stok varian produk '.$variant->product->name,
                        'created_by' => $actorId,
                    ]);
                }
            }

            $variant->update([
                'size' => $data['size'],
                'color' => $data['color'],
                'stock' => $newStock,
                'price' => $data['price'],
                'inventory_id' => $inventoryId,
            ]);

            return $variant->refresh();
        });
    }

    public function deleteVariant(ProductVariant $variant): void
    {
        if ($variant->orderItems()->exists()) {
            throw ValidationException::withMessages([
                'variant' => 'Varian tidak dapat dihapus karena sudah terdapat dalam riwayat pesanan.',
            ]);
        }

        $variant->delete();
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
