<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\InventoryCategory;
use App\Enums\InventoryMovementType;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;

class CatalogAndInventorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gresscollection.id')->first();

        // 1. Master Categories
        $categoriesData = [
            [
                'name' => 'Kaos Ready Stock',
                'slug' => 'kaos-ready-stock',
                'description' => 'Koleksi kaos polos premium dan kaos sablon khas Cirebon siap beli tanpa minimum order.',
            ],
            [
                'name' => 'Jaket & Sweater',
                'slug' => 'jaket-dan-sweater',
                'description' => 'Hoodie, crewneck, dan jaket kasual berbahan fleece lembut berkualitas konveksi Gress Collection.',
            ],
            [
                'name' => 'Seragam & Jersey',
                'slug' => 'seragam-dan-jersey',
                'description' => 'Polo shirt kerah dan kemeja kerja siap pakai maupun referensi pemesanan seragam instansi.',
            ],
            [
                'name' => 'Topi & Aksesoris',
                'slug' => 'topi-dan-aksesoris',
                'description' => 'Topi trucker, baseball cap, totebag kanvas, dan aksesoris merchandise.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 2. Raw Materials Inventory (kaos_polos & bahan_sablon)
        // Includes 2 items intentionally <= min_stock to test low-stock alerts immediately!
        $rawMaterials = [
            [
                'name' => 'Kaos Polos Cotton Combed 30s Hitam - Size M',
                'category' => InventoryCategory::KAOS_POLOS->value,
                'unit' => 'pcs',
                'stock' => 45,
                'min_stock' => 12,
                'price' => 33000,
            ],
            [
                'name' => 'Kaos Polos Cotton Combed 30s Hitam - Size L',
                'category' => InventoryCategory::KAOS_POLOS->value,
                'unit' => 'pcs',
                'stock' => 50,
                'min_stock' => 12,
                'price' => 33000,
            ],
            [
                // LOW STOCK #1: stock (3) < min_stock (10)
                'name' => 'Kaos Polos Cotton Combed 30s Hitam - Size XL',
                'category' => InventoryCategory::KAOS_POLOS->value,
                'unit' => 'pcs',
                'stock' => 3,
                'min_stock' => 10,
                'price' => 35000,
            ],
            [
                'name' => 'Kaos Polos Cotton Combed 24s Putih - Size L',
                'category' => InventoryCategory::KAOS_POLOS->value,
                'unit' => 'pcs',
                'stock' => 36,
                'min_stock' => 10,
                'price' => 36000,
            ],
            [
                // LOW STOCK #2: stock (2) < min_stock (5)
                'name' => 'Tinta Sablon Plastisol Putih Super Opaque (1 Kg)',
                'category' => InventoryCategory::BAHAN_SABLON->value,
                'unit' => 'kaleng',
                'stock' => 2,
                'min_stock' => 5,
                'price' => 145000,
            ],
            [
                'name' => 'Tinta Sablon Rubber Matsui Warna Dasar (1 Kg)',
                'category' => InventoryCategory::BAHAN_SABLON->value,
                'unit' => 'kaleng',
                'stock' => 12,
                'min_stock' => 4,
                'price' => 95000,
            ],
            [
                'name' => 'Roll Pet Film DTF Lebar 60cm',
                'category' => InventoryCategory::BAHAN_SABLON->value,
                'unit' => 'roll',
                'stock' => 6,
                'min_stock' => 2,
                'price' => 520000,
            ],
        ];

        foreach ($rawMaterials as $item) {
            $inventory = Inventory::updateOrCreate(
                ['name' => $item['name']],
                $item
            );

            if ($inventory->movements()->count() === 0 && $item['stock'] > 0) {
                InventoryMovement::create([
                    'inventory_id' => $inventory->id,
                    'type' => InventoryMovementType::IN->value,
                    'quantity' => $item['stock'],
                    'note' => 'Saldo stok awal gudang workshop Gress Collection',
                    'created_by' => $admin?->id,
                ]);
            }
        }

        // 3. Ready Stock Products + Linked Inventories (produk_jadi) + Variants + Images
        $catalogProducts = [
            [
                'category_slug' => 'kaos-ready-stock',
                'name' => 'Kaos Signature Cirebon Heritage Combed 30s',
                'slug' => 'kaos-signature-cirebon-heritage-combed-30s',
                'description' => 'Kaos edisi khas Cirebon berbahan 100% Cotton Combed 30s reaktif adem dengan sablon Plastisol eksklusif Mega Mendung modern.',
                'base_price' => 85000,
                'image' => 'products/kaos-cirebon-heritage.jpg',
                'variants' => [
                    ['size' => 'M', 'color' => 'Hitam Jet Black', 'stock' => 18, 'price' => 85000],
                    ['size' => 'L', 'color' => 'Hitam Jet Black', 'stock' => 24, 'price' => 85000],
                    ['size' => 'XL', 'color' => 'Hitam Jet Black', 'stock' => 15, 'price' => 90000],
                    ['size' => 'L', 'color' => 'Navy', 'stock' => 14, 'price' => 85000],
                ],
            ],
            [
                'category_slug' => 'kaos-ready-stock',
                'name' => 'Kaos Basic Essential Gress Cotton Combed 24s',
                'slug' => 'kaos-basic-essential-gress-combed-24s',
                'description' => 'Kaos basic harian gramasi tebal 24s yang nyaman, tidak menerawang, dan jahitan pundak rantai standar distro.',
                'base_price' => 65000,
                'image' => 'products/kaos-basic-essential.jpg',
                'variants' => [
                    ['size' => 'M', 'color' => 'Putih Bersih', 'stock' => 20, 'price' => 65000],
                    ['size' => 'L', 'color' => 'Putih Bersih', 'stock' => 25, 'price' => 65000],
                    ['size' => 'XL', 'color' => 'Sage Green', 'stock' => 12, 'price' => 70000],
                ],
            ],
            [
                'category_slug' => 'jaket-dan-sweater',
                'name' => 'Hoodie Pullover Fleece Heavyweight 280gsm',
                'slug' => 'hoodie-pullover-fleece-heavyweight-280gsm',
                'description' => 'Hoodie pullover berbahan Cotton Fleece tebal dengan kantong kanguru dan tali hoodie ujung besi.',
                'base_price' => 165000,
                'image' => 'products/hoodie-pullover-fleece.jpg',
                'variants' => [
                    ['size' => 'L', 'color' => 'Hitam', 'stock' => 10, 'price' => 165000],
                    ['size' => 'XL', 'color' => 'Maroon', 'stock' => 8, 'price' => 175000],
                ],
            ],
            [
                'category_slug' => 'seragam-dan-jersey',
                'name' => 'Polo Shirt Lacoste CVC Pique Bordir Minimalis',
                'slug' => 'polo-shirt-lacoste-cvc-pique',
                'description' => 'Kaos kerah bahan Lacoste CVC Pique menyerap keringat, cocok untuk seragam kasual kantor maupun komunitas.',
                'base_price' => 95000,
                'image' => 'products/polo-shirt-cvc.jpg',
                'variants' => [
                    ['size' => 'M', 'color' => 'Navy', 'stock' => 15, 'price' => 95000],
                    ['size' => 'L', 'color' => 'Navy', 'stock' => 20, 'price' => 95000],
                    ['size' => 'XL', 'color' => 'Putih', 'stock' => 10, 'price' => 100000],
                ],
            ],
            [
                'category_slug' => 'topi-dan-aksesoris',
                'name' => 'Totebag Kanvas Twill Tebal Sablon DTF',
                'slug' => 'totebag-kanvas-twill-sablon-dtf',
                'description' => 'Totebag kanvas twill kokoh lengkap dengan resleting utama dan cetakan DTF tahan lama.',
                'base_price' => 45000,
                'image' => 'products/totebag-kanvas.jpg',
                'variants' => [
                    ['size' => 'All Size', 'color' => 'Natural Broken White', 'stock' => 30, 'price' => 45000],
                ],
            ],
        ];

        foreach ($catalogProducts as $prodData) {
            $product = Product::updateOrCreate(
                ['slug' => $prodData['slug']],
                [
                    'category_id' => $categories[$prodData['category_slug']]->id,
                    'name' => $prodData['name'],
                    'description' => $prodData['description'],
                    'base_price' => $prodData['base_price'],
                    'status' => ProductStatus::ACTIVE->value,
                ]
            );

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'image' => $prodData['image'],
                ],
                ['is_primary' => true]
            );

            foreach ($prodData['variants'] as $varData) {
                $inventoryName = sprintf(
                    '%s (%s - %s)',
                    $product->name,
                    $varData['color'],
                    $varData['size']
                );

                $inventory = Inventory::updateOrCreate(
                    ['name' => $inventoryName],
                    [
                        'category' => InventoryCategory::PRODUK_JADI->value,
                        'unit' => 'pcs',
                        'stock' => $varData['stock'],
                        'min_stock' => 5,
                        'price' => $varData['price'],
                    ]
                );

                if ($inventory->movements()->count() === 0 && $varData['stock'] > 0) {
                    InventoryMovement::create([
                        'inventory_id' => $inventory->id,
                        'type' => InventoryMovementType::IN->value,
                        'quantity' => $varData['stock'],
                        'note' => 'Stok awal produk jadi ready stock katalog',
                        'created_by' => $admin?->id,
                    ]);
                }

                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'size' => $varData['size'],
                        'color' => $varData['color'],
                    ],
                    [
                        'stock' => $varData['stock'],
                        'price' => $varData['price'],
                        'inventory_id' => $inventory->id,
                    ]
                );
            }
        }
    }
}
