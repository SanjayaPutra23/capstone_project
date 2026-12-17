<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PortalController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ShopController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Company Profile & Storefront Routes (FR-PUB-01..02 & FR-SALE-01)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('public.about');
Route::get('/halaman/{slug}', [HomeController::class, 'showPage'])->name('public.page');
Route::get('/layanan', [HomeController::class, 'services'])->name('public.services');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('public.gallery');
Route::get('/kontak', [HomeController::class, 'contact'])->name('public.contact');
Route::post('/kontak', [HomeController::class, 'sendContactMessage'])->name('public.contact.send');
Route::get('/lokasi', [HomeController::class, 'location'])->name('public.location');
Route::get('/produk', [ShopController::class, 'index'])->name('public.products');
Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('public.products.show');
Route::get('/pesanan-custom', [HomeController::class, 'customOrder'])->name('public.custom-order');

/*
|--------------------------------------------------------------------------
| Authentication Routes (FR-AUTH-01)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Customer Portal & E-Commerce Routes (FR-AUTH-02 & FR-SALE-02..05 — role:customer)
|--------------------------------------------------------------------------
*/
Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function (): void {
        Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [PortalController::class, 'profile'])->name('profile');
        Route::put('/profile', [PortalController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [PortalController::class, 'updatePassword'])->name('profile.password');

        // Shopping Cart
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
        Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.items.update');
        Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.items.destroy');

        // Ready-Stock Checkout
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        // Ready-Stock Order History & Payment Proof Upload
        Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/payment', [CustomerOrderController::class, 'uploadPayment'])->name('orders.payment.upload');
    });

/*
|--------------------------------------------------------------------------
| Production Staff Workspace Routes (FR-AUTH-02 — role:staff)
|--------------------------------------------------------------------------
*/
Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff'])
    ->group(function (): void {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| Owner / Admin Management Routes (FR-AUTH-02, FR-02, FR-11, FR-SALE-04, FR-INV-01..03 — role:admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CMS Management (Phase 2)
        Route::prefix('cms')
            ->name('cms.')
            ->group(function (): void {
                Route::patch('pages/{page}/toggle-status', [PageController::class, 'toggleStatus'])
                    ->name('pages.toggle-status');
                Route::resource('pages', PageController::class)->except(['show']);
                Route::resource('services', ServiceController::class)->except(['show']);
                Route::resource('portfolios', PortfolioController::class)->except(['show']);
            });

        // Product Categories & Ready-Stock Products + Variants (Phase 3)
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
            ->name('products.toggle-status');
        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/variants', [ProductController::class, 'storeVariant'])
            ->name('products.variants.store');
        Route::put('products/{product}/variants/{variant}', [ProductController::class, 'updateVariant'])
            ->name('products.variants.update');
        Route::delete('products/{product}/variants/{variant}', [ProductController::class, 'destroyVariant'])
            ->name('products.variants.destroy');

        // Ready-Stock Orders & Payment Verification (Phase 3)
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])
            ->name('orders.payment.verify');
        Route::post('orders/{order}/reject-payment', [AdminOrderController::class, 'rejectPayment'])
            ->name('orders.payment.reject');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.status.update');

        // Master Inventory Management & Movement Audit Log (Phase 3)
        Route::get('inventories/movements', [InventoryController::class, 'movements'])
            ->name('inventories.movements');
        Route::post('inventories/{inventory}/adjust', [InventoryController::class, 'adjust'])
            ->name('inventories.adjust');
        Route::resource('inventories', InventoryController::class)->except(['show']);
    });
