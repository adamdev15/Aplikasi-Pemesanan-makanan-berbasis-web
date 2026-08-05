<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\TripayCallbackController;

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\KatalogController;
use App\Http\Controllers\User\KeranjangController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\PesananController;
use App\Http\Controllers\ProfileController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori', [HomeController::class, 'kategori'])->name('kategori.all');
Route::get('/tentang-kami', [HomeController::class, 'tentangKami'])->name('tentang.kami');
Route::get('/cara-pemesanan', [HomeController::class, 'caraPemesanan'])->name('cara.pemesanan');
Route::get('/kebijakan-pengembalian', [HomeController::class, 'kebijakanPengembalian'])->name('kebijakan.pengembalian');
Route::get('/syarat-ketentuan', [HomeController::class, 'syaratKetentuan'])->name('syarat.ketentuan');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/produk', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('katalog.show');

// User Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Profil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::put('/keranjang/item/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/item/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    // Checkout & Payment
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    
    // Pesanan / Riwayat
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{invoice}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::put('/pesanan/{invoice}/cancel', [PesananController::class, 'cancel'])->name('pesanan.cancel');
});

// Admin Routes
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('kategori', KategoriController::class)->except(['create', 'edit']);
    Route::resource('produk', ProdukController::class)->except(['create', 'edit']);
    
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{id}', [AdminOrderController::class, 'update'])->name('orders.update');
    
    Route::resource('users', UserController::class)->except(['create', 'edit']);
    
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
    Route::get('laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
});

Route::post('/tripay/callback', [TripayCallbackController::class, 'handle']);

require __DIR__.'/auth.php';
