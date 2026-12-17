<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\InventoryCategory;
use App\Enums\InventoryMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdjustStockRequest;
use App\Http\Requests\Admin\StoreInventoryRequest;
use App\Http\Requests\Admin\UpdateInventoryRequest;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Inventory::class);

        $category = $request->query('category');
        $search = trim((string) $request->query('q', ''));
        $onlyLowStock = $request->boolean('low_stock');

        $inventories = Inventory::query()
            ->when(
                is_string($category) && in_array($category, InventoryCategory::values(), true),
                fn ($query) => $query->where('category', $category)
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where('name', 'ilike', '%'.$search.'%')
            )
            ->when(
                $onlyLowStock,
                fn ($query) => $query->lowStock()
            )
            ->orderByRaw('CASE WHEN stock <= min_stock THEN 0 ELSE 1 END')
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_items' => Inventory::count(),
            'produk_jadi_count' => Inventory::where('category', InventoryCategory::PRODUK_JADI->value)->count(),
            'kaos_polos_count' => Inventory::where('category', InventoryCategory::KAOS_POLOS->value)->count(),
            'bahan_sablon_count' => Inventory::where('category', InventoryCategory::BAHAN_SABLON->value)->count(),
            'low_stock_count' => Inventory::lowStock()->count(),
        ];

        $lowStockAlerts = Inventory::lowStock()
            ->orderBy('stock')
            ->limit(6)
            ->get();

        return view('admin.inventories.index', compact(
            'inventories',
            'summary',
            'lowStockAlerts',
            'category',
            'search',
            'onlyLowStock'
        ));
    }

    public function create(): View
    {
        Gate::authorize('create', Inventory::class);

        return view('admin.inventories.form', [
            'inventory' => new Inventory(['min_stock' => 5, 'stock' => 0, 'unit' => 'pcs']),
            'isEdit' => false,
        ]);
    }

    public function store(StoreInventoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Inventory::class);

        $inventory = $this->inventoryService->createInventory(
            $request->validated(),
            $request->user()?->id
        );

        return redirect()->route('admin.inventories.index')
            ->with('success', 'Item inventaris "'.$inventory->name.'" berhasil ditambahkan.');
    }

    public function edit(Inventory $inventory): View
    {
        Gate::authorize('update', $inventory);

        $recentMovements = $inventory->movements()
            ->with('creator')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.inventories.form', [
            'inventory' => $inventory,
            'isEdit' => true,
            'recentMovements' => $recentMovements,
        ]);
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory): RedirectResponse
    {
        Gate::authorize('update', $inventory);

        $updated = $this->inventoryService->updateInventory($inventory, $request->validated());

        return redirect()->route('admin.inventories.index')
            ->with('success', 'Data inventaris "'.$updated->name.'" berhasil diperbarui.');
    }

    public function adjust(AdjustStockRequest $request, Inventory $inventory): RedirectResponse
    {
        Gate::authorize('adjust', $inventory);

        $validated = $request->validated();

        $updated = $this->inventoryService->adjustStock(
            $inventory->id,
            (string) $validated['type'],
            (int) $validated['quantity'],
            $validated['note'] ?? null,
            $request->user()?->id
        );

        $typeLabel = InventoryMovementType::from((string) $validated['type'])->label();

        return back()->with(
            'success',
            sprintf(
                '%s sebanyak %d %s untuk "%s" berhasil dicatat. Stok saat ini: %d %s.',
                $typeLabel,
                (int) $validated['quantity'],
                $updated->unit,
                $updated->name,
                $updated->stock,
                $updated->unit
            )
        );
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        Gate::authorize('delete', $inventory);

        $name = $inventory->name;
        $this->inventoryService->deleteInventory($inventory);

        return redirect()->route('admin.inventories.index')
            ->with('success', 'Item inventaris "'.$name.'" berhasil dihapus.');
    }

    public function movements(Request $request): View
    {
        Gate::authorize('viewAny', Inventory::class);

        $type = $request->query('type');
        $inventoryId = $request->query('inventory_id');

        $movements = InventoryMovement::with(['inventory', 'creator'])
            ->when(
                is_string($type) && in_array($type, InventoryMovementType::values(), true),
                fn ($query) => $query->where('type', $type)
            )
            ->when(
                is_numeric($inventoryId),
                fn ($query) => $query->where('inventory_id', (int) $inventoryId)
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $inventoryList = Inventory::orderBy('name')->get(['id', 'name', 'unit']);

        return view('admin.inventories.movements', compact(
            'movements',
            'inventoryList',
            'type',
            'inventoryId'
        ));
    }
}
