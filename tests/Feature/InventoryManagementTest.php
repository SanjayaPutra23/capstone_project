<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InventoryCategory;
use App\Enums\InventoryMovementType;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\CatalogAndInventorySeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            UserSeeder::class,
            CatalogAndInventorySeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@gresscollection.id')->firstOrFail();
    }

    public function test_admin_can_create_inventory_items_across_all_three_categories(): void
    {
        $payloads = [
            [
                'name' => 'Kaos Ready Stock Cirebon Pride - L / Hitam',
                'category' => InventoryCategory::PRODUK_JADI->value,
                'unit' => 'pcs',
                'stock' => 25,
                'min_stock' => 5,
                'price' => 89000,
                'note' => 'Stok awal batch produksi Desember',
            ],
            [
                'name' => 'Kaos Polos Cotton Bamboo 30s Maroon - XL',
                'category' => InventoryCategory::KAOS_POLOS->value,
                'unit' => 'pcs',
                'stock' => 40,
                'min_stock' => 10,
                'price' => 42000,
                'note' => 'Pengadaan bahan kaos polos baru',
            ],
            [
                'name' => 'Tinta Plastisol Putih Super White',
                'category' => InventoryCategory::BAHAN_SABLON->value,
                'unit' => 'kg',
                'stock' => 12,
                'min_stock' => 3,
                'price' => 135000,
                'note' => 'Restock tinta sablon workshop',
            ],
        ];

        foreach ($payloads as $payload) {
            $this->actingAs($this->admin)
                ->post(route('admin.inventories.store'), $payload)
                ->assertRedirect(route('admin.inventories.index'));

            $created = Inventory::where('name', $payload['name'])->firstOrFail();
            $this->assertSame($payload['category'], $created->category->value);
            $this->assertSame($payload['stock'], $created->stock);

            $this->assertDatabaseHas('inventory_movements', [
                'inventory_id' => $created->id,
                'type' => InventoryMovementType::IN->value,
                'quantity' => $payload['stock'],
                'created_by' => $this->admin->id,
            ]);
        }

        // Category filter works cleanly for all 3 categories
        $this->actingAs($this->admin)
            ->get(route('admin.inventories.index', ['category' => InventoryCategory::KAOS_POLOS->value]))
            ->assertOk()
            ->assertSee('Kaos Polos Cotton Bamboo 30s Maroon - XL');

        $this->actingAs($this->admin)
            ->get(route('admin.inventories.index', ['category' => InventoryCategory::BAHAN_SABLON->value]))
            ->assertOk()
            ->assertSee('Tinta Plastisol Putih Super White');
    }

    public function test_admin_can_atomically_adjust_stock_in_and_out_sync_linked_variants_and_prevent_negative_stock(): void
    {
        $variant = ProductVariant::whereNotNull('inventory_id')->firstOrFail();
        $inventory = Inventory::findOrFail($variant->inventory_id);
        $initialStock = $inventory->stock;

        // Stock IN (+15)
        $this->actingAs($this->admin)
            ->from(route('admin.inventories.index'))
            ->post(route('admin.inventories.adjust', $inventory), [
                'type' => InventoryMovementType::IN->value,
                'quantity' => 15,
                'note' => 'Tambahan hasil jahit workshop',
            ])
            ->assertRedirect(route('admin.inventories.index'));

        $this->assertSame($initialStock + 15, $inventory->fresh()->stock);
        $this->assertSame($initialStock + 15, $variant->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', [
            'inventory_id' => $inventory->id,
            'type' => InventoryMovementType::IN->value,
            'quantity' => 15,
            'note' => 'Tambahan hasil jahit workshop',
            'created_by' => $this->admin->id,
        ]);

        // Stock OUT (-5)
        $this->actingAs($this->admin)
            ->from(route('admin.inventories.index'))
            ->post(route('admin.inventories.adjust', $inventory), [
                'type' => InventoryMovementType::OUT->value,
                'quantity' => 5,
                'note' => 'Pengambilan sampel display toko',
            ])
            ->assertRedirect(route('admin.inventories.index'));

        $expectedAfterOut = $initialStock + 10;
        $this->assertSame($expectedAfterOut, $inventory->fresh()->stock);
        $this->assertSame($expectedAfterOut, $variant->fresh()->stock);

        // Attempt excessive OUT (must fail and keep stock unchanged)
        $movementsBeforeFail = InventoryMovement::where('inventory_id', $inventory->id)->count();

        $this->actingAs($this->admin)
            ->from(route('admin.inventories.index'))
            ->post(route('admin.inventories.adjust', $inventory), [
                'type' => InventoryMovementType::OUT->value,
                'quantity' => $expectedAfterOut + 50,
                'note' => 'Percobaan melebihi stok',
            ])
            ->assertRedirect(route('admin.inventories.index'))
            ->assertSessionHasErrors('quantity');

        $this->assertSame($expectedAfterOut, $inventory->fresh()->stock);
        $this->assertSame($movementsBeforeFail, InventoryMovement::where('inventory_id', $inventory->id)->count());

        // Audit log page renders movements
        $this->actingAs($this->admin)
            ->get(route('admin.inventories.movements', ['inventory_id' => $inventory->id]))
            ->assertOk()
            ->assertSee('Tambahan hasil jahit workshop')
            ->assertSee('Pengambilan sampel display toko');
    }

    public function test_low_stock_alert_detects_items_at_or_below_min_stock_on_inventory_page_and_admin_dashboard(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.inventories.store'), [
                'name' => 'Film DTF Roll Pet Coating 60cm',
                'category' => InventoryCategory::BAHAN_SABLON->value,
                'unit' => 'roll',
                'stock' => 2,
                'min_stock' => 4,
                'price' => 450000,
            ])
            ->assertRedirect(route('admin.inventories.index'));

        $criticalItem = Inventory::where('name', 'Film DTF Roll Pet Coating 60cm')->firstOrFail();
        $this->assertTrue($criticalItem->isLowStock());
        $this->assertTrue(Inventory::lowStock()->whereKey($criticalItem->id)->exists());

        $this->actingAs($this->admin)
            ->get(route('admin.inventories.index', ['low_stock' => 1]))
            ->assertOk()
            ->assertSee('Peringatan Stok Minimum')
            ->assertSee('Film DTF Roll Pet Coating 60cm');

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pantauan Stok Menipis');
    }

    public function test_admin_can_manage_products_images_and_variants_while_non_admins_are_forbidden(): void
    {
        Storage::fake('public');

        $category = Category::firstOrFail();
        $productImage = UploadedFile::fake()->image('jaket-coach-cirebon.jpg', 900, 900);

        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Jaket Coach Parasut Taslan Waterproof',
                'slug' => '',
                'description' => 'Jaket coach tahan angin dan percikan air dengan sablon plastisol.',
                'base_price' => 175000,
                'status' => ProductStatus::ACTIVE->value,
                'image' => $productImage,
            ])
            ->assertRedirect();

        $product = Product::where('slug', 'jaket-coach-parasut-taslan-waterproof')->firstOrFail();
        $this->assertNotNull($product->primaryImage);
        Storage::disk('public')->assertExists($product->primaryImage->image);

        // Add variant with automatic inventory link
        $this->actingAs($this->admin)
            ->post(route('admin.products.variants.store', $product), [
                'size' => 'XL',
                'color' => 'Navy Gelap',
                'stock' => 18,
                'price' => 180000,
                'auto_create_inventory' => '1',
            ])
            ->assertRedirect(route('admin.products.edit', $product));

        $variant = $product->variants()->firstOrFail();
        $this->assertSame(18, $variant->stock);
        $this->assertNotNull($variant->inventory_id);

        // Storefront immediately shows new product and variant
        $this->get(route('public.products.show', $product->slug))
            ->assertOk()
            ->assertSee('Jaket Coach Parasut Taslan Waterproof')
            ->assertSee('Navy Gelap');

        // RBAC check for non-admins
        $staff = User::where('email', 'staff@gresscollection.id')->firstOrFail();
        $customer = User::where('email', 'pelanggan@gresscollection.id')->firstOrFail();

        $this->actingAs($staff)->get(route('admin.inventories.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.inventories.index'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.products.store'), [])->assertForbidden();
    }
}
