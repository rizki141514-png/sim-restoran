<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY — Semua modul
|--------------------------------------------------------------------------
| Menu, Kategori, Meja, Laporan Lengkap, Manajemen User
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)->except(['show']);
    Route::resource('menus', \App\Http\Controllers\MenuController::class);
    Route::patch('/menus/{menu}/toggle', [\App\Http\Controllers\MenuController::class, 'toggleAvailability'])->name('menus.toggle');
    Route::resource('users', \App\Http\Controllers\UserController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| KASIR — Pembayaran & Laporan Transaksi
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/', [\App\Http\Controllers\PaymentController::class, 'index'])->name('index');
    Route::get('/{order}/pay', [\App\Http\Controllers\PaymentController::class, 'show'])->name('pay');
    Route::post('/{order}/process', [\App\Http\Controllers\PaymentController::class, 'store'])->name('process');
    Route::get('/{order}/receipt', [\App\Http\Controllers\PaymentController::class, 'receipt'])->name('receipt');
});

/*
|--------------------------------------------------------------------------
| PELAYAN — Input Order & Lihat Status Meja
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,kasir,pelayan'])->group(function () {
    Route::resource('orders', \App\Http\Controllers\OrderController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('/orders/{order}/status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Pelayan dan Kasir juga perlu akses ke status Meja (Tables)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('tables', \App\Http\Controllers\TableController::class)->except(['show']);
        Route::patch('/tables/{table}/status', [\App\Http\Controllers\TableController::class, 'updateStatus'])->name('tables.status');
    });
});

/*
|--------------------------------------------------------------------------
| LAPORAN — Admin & Kasir
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,kasir'])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReportController::class, 'index'])->name('index');
    Route::get('/export/pdf', [\App\Http\Controllers\ReportController::class, 'exportPdf'])->name('export.pdf');
    Route::get('/export/csv', [\App\Http\Controllers\ReportController::class, 'exportCsv'])->name('export.csv');
});

require __DIR__.'/auth.php';
