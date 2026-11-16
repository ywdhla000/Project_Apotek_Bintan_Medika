<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuktiController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\EtalaseController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\QrPaymentController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// ---------- tamu ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('daftar');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->middleware('throttle:10,1')->name('admin.login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// webhook payment gateway (tanpa login & tanpa CSRF; diamankan tanda tangan HMAC)
Route::post('/webhook/qr', [QrPaymentController::class, 'webhook'])->withoutMiddleware([ValidateCsrfToken::class]);

// ---------- pembeli ----------
Route::middleware('auth')->group(function () {
    Route::get('/', [EtalaseController::class, 'index'])->name('etalase');

    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/tambah/{obat}', [CartController::class, 'add'])->name('keranjang.tambah');
    Route::post('/beli-langsung/{obat}', [CartController::class, 'buyNow'])->name('beli');
    Route::patch('/keranjang/{obat}', [CartController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{obat}', [CartController::class, 'destroy'])->name('keranjang.hapus');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout');

    Route::get('/riwayat', [OrderController::class, 'riwayat'])->name('riwayat');
    Route::get('/pesanan/{order:no}/struk', [OrderController::class, 'struk'])->name('struk');
    Route::get('/pesanan/{order:no}/bukti', [BuktiController::class, 'show'])->name('bukti.show');
    Route::post('/pesanan/{order:no}/bukti', [BuktiController::class, 'store'])->name('bukti.store');
    Route::post('/pesanan/{order:no}/simulasi-bayar', [QrPaymentController::class, 'simulasi'])->name('simulasi.bayar');

    // berkas privat (pemilik pesanan / admin)
    Route::get('/berkas/resep/{order:no}', [FileController::class, 'resep'])->name('berkas.resep');
    Route::get('/berkas/bukti/{order:no}', [FileController::class, 'bukti'])->name('berkas.bukti');
});

// ---------- admin ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('obat', Admin\ObatController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('supplier', Admin\SupplierController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('pesanan', [Admin\OrderController::class, 'index'])->name('pesanan');
    Route::post('pesanan/{order:no}/verifikasi', [Admin\OrderController::class, 'verifikasi'])->name('pesanan.verifikasi');
    Route::post('pesanan/{order:no}/status', [Admin\OrderController::class, 'status'])->name('pesanan.status');
    Route::post('pesanan/{order:no}/bayar', [Admin\OrderController::class, 'bayar'])->name('pesanan.bayar');

    Route::get('konfirmasi', [Admin\PaymentController::class, 'index'])->name('konfirmasi');
    Route::post('konfirmasi/{order:no}', [Admin\PaymentController::class, 'decide'])->name('konfirmasi.decide');

    Route::get('scan', [Admin\ScanController::class, 'index'])->name('scan');
    Route::get('scan/cari', [Admin\ScanController::class, 'cari'])->name('scan.cari');
});