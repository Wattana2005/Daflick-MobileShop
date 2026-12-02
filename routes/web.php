<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Dome - POS System Laravel
|-------------------------------------------------------------------------- 
*/

// 🏠 หน้าแรก (Landing Page)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 📊 Dashboard (หลังล็อกอิน)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 🧍‍♂️ กลุ่มที่ต้องล็อกอินก่อนถึงจะเข้าได้
Route::middleware('auth')->group(function () {
    Route::get('/notifications/low-stock', [App\Http\Controllers\ProductController::class, 'lowStockNotifications'])
    ->name('notifications.lowstock')
    ->middleware('auth');

    // 👤 โปรไฟล์ (ของ Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 📦 Products (CRUD)
    Route::resource('products', ProductController::class);

    // 👥 Customers (CRUD)
    Route::resource('customers', CustomerController::class);
    Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');


    // 🧾 Sales
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'downloadInvoice'])->name('sales.invoice');
    Route::delete('/sales/{id}', [SaleController::class, 'destroy'])->name('sales.destroy');

    // 📈 Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/reports/top-products', [App\Http\Controllers\ReportController::class, 'topProducts'])
    ->name('reports.top_products')
    ->middleware('auth');


});

// Breeze Auth Routes (Login/Register/Forgot Password etc.)
require __DIR__.'/auth.php';
