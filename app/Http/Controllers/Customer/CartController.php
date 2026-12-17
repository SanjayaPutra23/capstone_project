<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddToCartRequest;
use App\Http\Requests\Customer\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $cart = $this->cartService->getOrCreateCart($user);
        $totalAmount = $this->cartService->calculateTotal($cart);

        return view('customer.cart.index', compact('cart', 'totalAmount'));
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        $cartItem = $this->cartService->addItem(
            $user,
            (int) $validated['variant_id'],
            (int) $validated['quantity']
        );

        $cartItem->loadMissing('variant.product');

        return redirect()->route('customer.cart.index')
            ->with(
                'success',
                sprintf(
                    'Produk "%s" (%s / %s) berhasil ditambahkan ke keranjang belanja.',
                    $cartItem->variant?->product?->name ?? 'Produk',
                    $cartItem->variant?->size ?? '-',
                    $cartItem->variant?->color ?? '-'
                )
            );
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->cartService->updateItemQuantity(
            $user,
            $cartItem,
            (int) $request->validated('quantity')
        );

        return redirect()->route('customer.cart.index')
            ->with('success', 'Jumlah item keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->cartService->removeItem($user, $cartItem);

        return redirect()->route('customer.cart.index')
            ->with('success', 'Item berhasil dihapus dari keranjang belanja.');
    }
}
