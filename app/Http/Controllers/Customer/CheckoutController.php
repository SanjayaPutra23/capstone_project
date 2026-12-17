<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('create', Order::class);

        /** @var User $user */
        $user = $request->user();

        $cart = $this->cartService->getOrCreateCart($user);

        if ($cart->items->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Silakan tambahkan produk sebelum checkout.');
        }

        $totalAmount = $this->cartService->calculateTotal($cart);

        return view('customer.checkout.index', compact('user', 'cart', 'totalAmount'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        Gate::authorize('create', Order::class);

        /** @var User $user */
        $user = $request->user();

        $order = $this->orderService->checkoutFromCart(
            $user,
            $request->validated(),
            $request->file('payment_proof')
        );

        $message = $request->hasFile('payment_proof')
            ? 'Pesanan '.$order->order_code.' berhasil dibuat bersama bukti pembayaran dan sedang menunggu verifikasi Admin.'
            : 'Pesanan '.$order->order_code.' berhasil dibuat. Silakan unggah bukti pembayaran agar pesanan segera diproses.';

        return redirect()->route('customer.orders.show', $order)
            ->with('success', $message);
    }
}
