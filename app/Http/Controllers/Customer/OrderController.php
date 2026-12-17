<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\UploadPaymentProofRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Order::class);

        /** @var User $user */
        $user = $request->user();
        $status = $request->query('status');

        $orders = Order::with(['items.variant.product', 'latestPayment'])
            ->where('user_id', $user->id)
            ->when(
                is_string($status) && in_array($status, OrderStatus::values(), true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load([
            'items.variant.product.primaryImage',
            'payments' => fn ($query) => $query->with('verifier')->latest('id'),
            'latestPayment.verifier',
            'productions.latestQualityControl',
            'productions.logs' => fn ($query) => $query->latest('id'),
        ]);

        return view('customer.orders.show', compact('order'));
    }

    public function uploadPayment(UploadPaymentProofRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('uploadPayment', $order);

        $this->orderService->submitPaymentProof($order, $request->file('proof'));

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Bukti pembayaran untuk pesanan '.$order->order_code.' berhasil diunggah dan sedang menunggu verifikasi Admin.');
    }
}
