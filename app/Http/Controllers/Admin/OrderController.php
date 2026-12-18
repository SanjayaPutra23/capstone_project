<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPaymentRequest;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('manage', Order::class);

        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with(['user', 'items', 'latestPayment'])
            ->when(
                is_string($status) && in_array($status, OrderStatus::values(), true),
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('order_code', 'ilike', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'ilike', '%'.$search.'%')
                                ->orWhere('email', 'ilike', '%'.$search.'%');
                        });
                })
            )
            ->orderByRaw("CASE WHEN status = 'waiting_verification' THEN 0 WHEN status = 'pending_payment' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statusCounts = DB::table('orders')
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $summary = [
            'total' => (int) $statusCounts->sum(),
            'waiting_verification' => (int) ($statusCounts[OrderStatus::WAITING_VERIFICATION->value] ?? 0),
            'pending_payment' => (int) ($statusCounts[OrderStatus::PENDING_PAYMENT->value] ?? 0),
            'processing' => (int) ($statusCounts[OrderStatus::PROCESSING->value] ?? 0),
            'ready_for_pickup' => (int) ($statusCounts[OrderStatus::READY_FOR_PICKUP->value] ?? 0),
            'completed' => (int) ($statusCounts[OrderStatus::COMPLETED->value] ?? 0),
            'rejected' => (int) ($statusCounts[OrderStatus::REJECTED->value] ?? 0),
        ];

        return view('admin.orders.index', compact('orders', 'summary', 'status', 'search'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('manage', $order);

        $order->load([
            'user',
            'items.variant.product.primaryImage',
            'items.variant.inventory',
            'payments' => fn ($query) => $query->with('verifier')->latest('id'),
            'latestPayment.verifier',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage', $order);

        $verifiedOrder = $this->orderService->verifyOrderPayment(
            $order->id,
            (int) $request->user()->id
        );

        return redirect()->route('admin.orders.show', $verifiedOrder)
            ->with('success', 'Pembayaran pesanan '.$verifiedOrder->order_code.' berhasil diverifikasi. Stok varian & inventaris gudang telah dipotong secara atomik.');
    }

    public function rejectPayment(RejectPaymentRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage', $order);

        $rejectedOrder = $this->orderService->rejectOrderPayment(
            $order->id,
            (int) $request->user()->id,
            (string) $request->validated('rejection_note')
        );

        return redirect()->route('admin.orders.show', $rejectedOrder)
            ->with('success', 'Pembayaran pesanan '.$rejectedOrder->order_code.' ditolak tanpa pemotongan stok. Catatan penolakan telah dikirim ke pelanggan.');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('manage', $order);

        $updated = $this->orderService->updateOrderStatus(
            $order,
            (string) $request->validated('status')
        );

        return redirect()->route('admin.orders.show', $updated)
            ->with('success', 'Status pesanan '.$updated->order_code.' berhasil diperbarui menjadi "'.$updated->status->label().'".');
    }
}
