<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LapanganController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\ReservasiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\Admin\KelolaPelangganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MidtransNotificationController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/admin/login', fn() => view('admin.login'))->name('admin.login')->middleware('guest');
Route::post('/admin/login', [LoginController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [LoginController::class, 'destroy'])->name('admin.logout');

Route::get('/jadwal-pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/booking', [BookingController::class, 'create'])->name('pelanggan.booking.create');
Route::post('/pelanggan/booking', [BookingController::class, 'store'])->name('pelanggan.booking.store');
Route::get('/pelanggan/booking/{kodeReservasi}/selesai', [BookingController::class, 'confirmation'])->name('pelanggan.booking.confirmation');
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])
    ->name('midtrans.notification');


Route::middleware(['auth', 'no-back-history'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kelola Lapangan
    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::post('/lapangan', [LapanganController::class, 'store'])->name('lapangan.store');
    Route::put('/lapangan/{lapangan}', [LapanganController::class, 'update'])->name('lapangan.update');
    Route::patch('/lapangan/{lapangan}/toggle-status', [LapanganController::class, 'toggleStatus'])->name('lapangan.toggle-status');
    Route::delete('/lapangan/{lapangan}', [LapanganController::class, 'destroy'])->name('lapangan.destroy');

    // Reservasi (termasuk laporan reservasi)
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/{reservasi}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::put('/reservasi/{reservasi}', [ReservasiController::class, 'update'])->name('reservasi.update');
    Route::get('/reservasi-export/pdf', [ReservasiController::class, 'exportPdf'])->name('reservasi.export-pdf');
    Route::get('/reservasi-export/excel', [ReservasiController::class, 'exportExcel'])->name('reservasi.export-excel');
    Route::get('reservasi/{reservasi}/struk', [ReservasiController::class, 'struk'])
    ->name('reservasi.struk');

    // Pembayaran (termasuk laporan pembayaran)
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::put('/pembayaran/{pembayaran}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::get('/pembayaran-export/pdf', [PembayaranController::class, 'exportPdf'])->name('pembayaran.export-pdf');
    Route::get('/pembayaran-export/excel', [PembayaranController::class, 'exportExcel'])->name('pembayaran.export-excel');

    // Pelanggan
    Route::get('pelanggan', [KelolaPelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('pelanggan/{pelanggan}', [KelolaPelangganController::class, 'show'])->name('pelanggan.show');
});
