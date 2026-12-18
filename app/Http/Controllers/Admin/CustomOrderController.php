<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CustomOrderStatus;
use App\Enums\InventoryCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectCustomOrderRequest;
use App\Http\Requests\Admin\RequestCustomOrderRevisionRequest;
use App\Http\Requests\Admin\SendQuotationRequest;
use App\Models\CustomOrder;
use App\Models\Inventory;
use App\Services\CustomOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomOrderController extends Controller
{
    public function __construct(
        private readonly CustomOrderService $customOrderService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('manage', CustomOrder::class);

        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $customOrders = CustomOrder::with(['user', 'files', 'latestQuotation', 'productions'])
            ->when(
                is_string($status) && in_array($status, CustomOrderStatus::values(), true),
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('order_code', 'ilike', '%'.$search.'%')
                        ->orWhere('product_type', 'ilike', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'ilike', '%'.$search.'%')
                                ->orWhere('email', 'ilike', '%'.$search.'%');
                        });
                })
            )
            ->orderByRaw("CASE WHEN status = 'pending_review' THEN 0 WHEN status = 'needs_revision' THEN 1 WHEN status = 'quoted' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusCounts = DB::table('custom_orders')
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $summary = [
            'total' => (int) $statusCounts->sum(),
            'pending_review' => (int) ($statusCounts[CustomOrderStatus::PENDING_REVIEW->value] ?? 0),
            'needs_revision' => (int) ($statusCounts[CustomOrderStatus::NEEDS_REVISION->value] ?? 0),
            'quoted' => (int) ($statusCounts[CustomOrderStatus::QUOTED->value] ?? 0),
            'in_production' => (int) ($statusCounts[CustomOrderStatus::IN_PRODUCTION->value] ?? 0),
            'completed' => (int) ($statusCounts[CustomOrderStatus::COMPLETED->value] ?? 0),
            'rejected' => (int) ($statusCounts[CustomOrderStatus::REJECTED->value] ?? 0),
        ];

        return view('admin.custom-orders.index', compact('customOrders', 'summary', 'status', 'search'));
    }

    public function show(CustomOrder $customOrder): View
    {
        Gate::authorize('manage', $customOrder);

        $customOrder->load([
            'user',
            'files',
            'quotations' => fn ($query) => $query->latest('id'),
            'latestQuotation',
            'productions.logs.updater',
        ]);

        $materialInventories = Inventory::whereIn('category', [
            InventoryCategory::KAOS_POLOS->value,
            InventoryCategory::BAHAN_SABLON->value,
        ])
            ->orderBy('category')
            ->orderBy('stock')
            ->get();

        return view('admin.custom-orders.show', compact('customOrder', 'materialInventories'));
    }

    public function requestRevision(RequestCustomOrderRevisionRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        Gate::authorize('manage', $customOrder);

        $updated = $this->customOrderService->requestRevision(
            $customOrder,
            (string) $request->validated('admin_revision_note')
        );

        return redirect()->route('admin.custom-orders.show', $updated)
            ->with(
                'success',
                'Permintaan revisi spesifikasi/desain berhasil dikirim kepada pelanggan untuk pesanan '.$updated->order_code.'.'
            );
    }

    public function sendQuotation(SendQuotationRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        Gate::authorize('manage', $customOrder);

        $quotation = $this->customOrderService->sendQuotation(
            $customOrder,
            $request->validated()
        );

        return redirect()->route('admin.custom-orders.show', $customOrder)
            ->with(
                'success',
                sprintf(
                    'Penawaran harga sebesar Rp %s (berlaku s.d. %s) berhasil dikirim untuk pesanan %s.',
                    number_format((float) $quotation->estimated_cost, 0, ',', '.'),
                    $quotation->valid_until->format('d M Y'),
                    $customOrder->order_code
                )
            );
    }

    public function reject(RejectCustomOrderRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        Gate::authorize('manage', $customOrder);

        $rejected = $this->customOrderService->rejectCustomOrder(
            $customOrder,
            (string) $request->validated('rejection_reason')
        );

        return redirect()->route('admin.custom-orders.show', $rejected)
            ->with('success', 'Pesanan custom '.$rejected->order_code.' telah ditolak beserta catatan alasan.');
    }
}
