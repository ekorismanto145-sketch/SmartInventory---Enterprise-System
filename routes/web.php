<?php

use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard produk
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Autentikasi (Hanya Login & Logout, tanpa Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Lihat Dashboard, Stok, Insight AI & Profil (Admin & Kasir)
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/api/dashboard-stats', [ProductController::class, 'dashboardStats'])->name('dashboard.stats');
    Route::get('/ai-insight', [ReportController::class, 'aiInsight'])->name('reports.ai');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
});

// CRUD Stok Barang & Penjualan (Khusus Kasir)
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::resource('products', ProductController::class)->except(['index', 'show']);
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
});

// Fitur Khusus Admin: Kelola Akun Kasir/Admin & Laporan
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// REST API Endpoint
Route::prefix('api')->withoutMiddleware([ValidateCsrfToken::class])->group(function () {
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::post('/products', [ProductApiController::class, 'store']);
    Route::delete('/products/{id}', [ProductApiController::class, 'destroy']);
});
