<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Enums\CustomOrderStatus;
use App\Enums\ProductStatus;
use App\Enums\QuotationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\UpdatePasswordRequest;
use App\Http\Requests\Customer\UpdateProfileRequest;
use App\Models\CustomOrder;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function dashboard(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $summary = [
            'orders_count' => $user->orders()->count(),
            'custom_orders_count' => $user->customOrders()->count(),
            'active_quotations_count' => Quotation::whereHas('customOrder', fn ($q) => $q->where('user_id', $user->id))
                ->where('status', QuotationStatus::SENT->value)
                ->count(),
            'cart_items_count' => $user->cart?->items()->sum('quantity') ?? 0,
        ];

        $featuredProducts = Product::with(['category', 'variants', 'primaryImage'])
            ->where('status', ProductStatus::ACTIVE->value)
            ->latest()
            ->limit(3)
            ->get();

        $activeCustomProductions = CustomOrder::with(['productions.latestQualityControl'])
            ->where('user_id', $user->id)
            ->whereIn('status', [
                CustomOrderStatus::IN_PRODUCTION->value,
                CustomOrderStatus::COMPLETED->value,
            ])
            ->latest('updated_at')
            ->limit(4)
            ->get();

        return view('customer.dashboard', compact('user', 'summary', 'featuredProducts', 'activeCustomProductions'));
    }

    public function profile(Request $request): View
    {
        /** @var User $user */
        $user = $request->user()->loadMissing('role');

        return view('customer.profile', compact('user'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->updateProfile($user, $request->validated());

        return redirect()->route('customer.profile')
            ->with('success', 'Informasi profil Anda berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->authService->updatePassword($user, (string) $request->validated('password'));

        return redirect()->route('customer.profile')
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
