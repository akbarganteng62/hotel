<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// Public & User Routes (U1 - U5)
Route::get('/', [RoomController::class, 'beranda'])->name('user.beranda');
Route::get('/kamar/cari', [RoomController::class, 'search'])->name('user.cari_kamar');
Route::get('/layanan', [RoomController::class, 'layanan'])->name('user.layanan');
Route::get('/kamar/{id}', [RoomController::class, 'show'])->name('user.detail_kamar');

// Autentikasi (U2, U3)
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected User Routes (U6 - U10)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/reservasi/buat/{id_kamar}', [ReservationController::class, 'create'])->name('user.reservasi.create');
    Route::post('/reservasi/simpan', [ReservationController::class, 'store'])->name('user.reservasi.store');
    Route::get('/riwayat-reservasi', [ReservationController::class, 'index'])->name('user.riwayat');
    Route::get('/reservasi/{kode}', [ReservationController::class, 'show'])->name('user.detail_reservasi');
    Route::post('/reservasi/{kode}/batal', [ReservationController::class, 'cancel'])->name('user.reservasi.cancel');

    Route::get('/pembayaran/{kode}', [PaymentController::class, 'show'])->name('user.pembayaran');
    Route::post('/pembayaran/{kode}', [PaymentController::class, 'store'])->name('user.pembayaran.store');

    Route::get('/profil', [AuthController::class, 'profile'])->name('user.profil');
    Route::post('/profil', [AuthController::class, 'updateProfile'])->name('user.profil.update');
    Route::post('/profil/sandi', [AuthController::class, 'updatePassword'])->name('user.profil.password');
});

// Protected Admin Routes (A1 - A9)
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/verifikasi-pembayaran', [AdminController::class, 'verifikasiIndex'])->name('verifikasi');
    Route::post('/verifikasi-pembayaran/{id}', [AdminController::class, 'verifikasiStore'])->name('verifikasi.store');

    Route::get('/reservasi', [AdminController::class, 'reservasiIndex'])->name('reservasi');
    Route::post('/reservasi/{id}/batal', [AdminController::class, 'reservasiCancel'])->name('reservasi.cancel');

    Route::get('/checkin-checkout', [AdminController::class, 'checkinIndex'])->name('checkin');
    Route::post('/checkin/{id}', [AdminController::class, 'processCheckin'])->name('checkin.process');
    Route::post('/checkout/{id}', [AdminController::class, 'processCheckout'])->name('checkout.process');

    Route::get('/kamar', [AdminController::class, 'kamarIndex'])->name('kamar');
    Route::post('/kamar', [AdminController::class, 'kamarStore'])->name('kamar.store');
    Route::post('/kamar/{id}/toggle', [AdminController::class, 'kamarToggleStatus'])->name('kamar.toggle');
    Route::post('/tipe-kamar/{id}', [AdminController::class, 'tipeUpdate'])->name('tipe.update');

    Route::get('/layanan', [AdminController::class, 'layananIndex'])->name('layanan');
    Route::post('/layanan', [AdminController::class, 'layananStore'])->name('layanan.store');
    Route::post('/layanan/{id}/toggle', [AdminController::class, 'layananToggle'])->name('layanan.toggle');

    Route::get('/rekening', [AdminController::class, 'rekeningIndex'])->name('rekening');
    Route::post('/rekening', [AdminController::class, 'rekeningStore'])->name('rekening.store');
    Route::post('/rekening/{id}/toggle', [AdminController::class, 'rekeningToggle'])->name('rekening.toggle');

    Route::get('/pengguna', [AdminController::class, 'penggunaIndex'])->name('pengguna');
    Route::post('/pengguna/{id}/toggle', [AdminController::class, 'penggunaToggleStatus'])->name('pengguna.toggle');

    Route::get('/laporan', [AdminController::class, 'laporanIndex'])->name('laporan');
    Route::get('/laporan/export-csv', [AdminController::class, 'laporanExportCsv'])->name('laporan.export');
});
