<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomOrderController as AdminCustomOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductionController as AdminProductionController;
use App\Http\Controllers\Admin\ProductionCostController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CustomOrderController as CustomerCustomOrderController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PortalController;
use App\Http\Controllers\CustomOrderFileController;
use App\Http\Controllers\Public\CustomOrderController as PublicCustomOrderController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ShopController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ProductionController as StaffProductionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Company Profile, Storefront & Custom Order Entry Routes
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
Route::get('/pesanan-custom', [PublicCustomOrderController::class, 'create'])->name('public.custom-order');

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
| Protected Custom Order Design File Access (FR-CUST-02 & NFR-02 — Policy Enforced)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function (): void {
    Route::get('/custom-order-files/{customOrderFile}', [CustomOrderFileController::class, 'show'])
        ->name('custom-order-files.show');
    Route::get('/custom-order-files/{customOrderFile}/download', [CustomOrderFileController::class, 'download'])
        ->name('custom-order-files.download');
});

/*
|--------------------------------------------------------------------------
| Customer Portal, E-Commerce & Custom Order Routes (role:customer)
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

        // Custom Orders & Quotation Review / Approval Gate (Phase 4)
        Route::get('/custom-orders', [CustomerCustomOrderController::class, 'index'])->name('custom-orders.index');
        Route::get('/custom-orders/create', [CustomerCustomOrderController::class, 'create'])->name('custom-orders.create');
        Route::post('/custom-orders', [CustomerCustomOrderController::class, 'store'])->name('custom-orders.store');
        Route::get('/custom-orders/{customOrder}', [CustomerCustomOrderController::class, 'show'])->name('custom-orders.show');
        Route::put('/custom-orders/{customOrder}/revise', [CustomerCustomOrderController::class, 'revise'])
            ->name('custom-orders.revise');
        Route::post('/custom-orders/{customOrder}/quotation/respond', [CustomerCustomOrderController::class, 'respondQuotation'])
            ->name('custom-orders.quotation.respond');
        Route::get('/quotations', [CustomerCustomOrderController::class, 'quotations'])->name('quotations.index');
    });

/*
|--------------------------------------------------------------------------
| Production Staff Workshop Workspace Routes (FR-PROD-01..03 — role:staff, Strictly Non-Financial)
|--------------------------------------------------------------------------
*/
Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff'])
    ->group(function (): void {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::get('/productions', [StaffProductionController::class, 'index'])->name('productions.index');
        Route::get('/productions/{production}', [StaffProductionController::class, 'show'])->name('productions.show');
        Route::patch('/productions/{production}/stage', [StaffProductionController::class, 'updateStage'])
            ->name('productions.stage.update');
        Route::post('/productions/{production}/quality-control', [StaffProductionController::class, 'storeQualityControl'])
            ->name('productions.qc.store');
    });

/*
|--------------------------------------------------------------------------
| Owner / Admin Management Routes (role:admin)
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

        // Custom Order Review, Revision & Quotation Management (Phase 4)
        Route::get('custom-orders', [AdminCustomOrderController::class, 'index'])->name('custom-orders.index');
        Route::get('custom-orders/{customOrder}', [AdminCustomOrderController::class, 'show'])->name('custom-orders.show');
        Route::post('custom-orders/{customOrder}/request-revision', [AdminCustomOrderController::class, 'requestRevision'])
            ->name('custom-orders.request-revision');
        Route::post('custom-orders/{customOrder}/quotation', [AdminCustomOrderController::class, 'sendQuotation'])
            ->name('custom-orders.quotation.send');
        Route::post('custom-orders/{customOrder}/reject', [AdminCustomOrderController::class, 'reject'])
            ->name('custom-orders.reject');

        // Master Inventory Management & Movement Audit Log (Phase 3)
        Route::get('inventories/movements', [InventoryController::class, 'movements'])
            ->name('inventories.movements');
        Route::post('inventories/{inventory}/adjust', [InventoryController::class, 'adjust'])
            ->name('inventories.adjust');
        Route::resource('inventories', InventoryController::class)->except(['show']);

        // Production Queue Monitoring, Scheduling & Quality Control (Phase 5)
        Route::get('productions', [AdminProductionController::class, 'index'])->name('productions.index');
        Route::get('productions/{production}', [AdminProductionController::class, 'show'])->name('productions.show');
        Route::patch('productions/{production}/stage', [AdminProductionController::class, 'updateStage'])
            ->name('productions.stage.update');
        Route::post('productions/{production}/quality-control', [AdminProductionController::class, 'storeQualityControl'])
            ->name('productions.qc.store');

        // Production Cost (HPP) Management (Phase 6)
        Route::get('costs', [ProductionCostController::class, 'index'])->name('costs.index');
        Route::get('costs/{production}/edit', [ProductionCostController::class, 'edit'])->name('costs.edit');
        Route::post('costs/{production}', [ProductionCostController::class, 'store'])->name('costs.store');
        Route::put('costs/{production}', [ProductionCostController::class, 'update'])->name('costs.update');

        // Production Staff Account Management (Phase 6)
        Route::resource('staff', StaffController::class)
            ->parameters(['staff' => 'staff'])
            ->except(['show']);

        // Business Reporting, Snapshots & PDF/CSV Exports (Phase 6)
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('reports/snapshots', [ReportController::class, 'storeSnapshot'])->name('reports.snapshots.store');
        Route::get('reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');
        Route::get('reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    });
