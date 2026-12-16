<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\PortalController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Company Profile & Storefront Preview Routes (FR-PUB-01 & FR-PUB-02)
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
Route::get('/produk', [HomeController::class, 'products'])->name('public.products');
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
| Customer Portal Routes (FR-AUTH-02 — role:customer)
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
| Owner / Admin Management & CMS Routes (FR-AUTH-02 & FR-02 — role:admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::prefix('cms')
            ->name('cms.')
            ->group(function (): void {
                Route::patch('pages/{page}/toggle-status', [PageController::class, 'toggleStatus'])
                    ->name('pages.toggle-status');
                Route::resource('pages', PageController::class)->except(['show']);
                Route::resource('services', ServiceController::class)->except(['show']);
                Route::resource('portfolios', PortfolioController::class)->except(['show']);
            });
    });
