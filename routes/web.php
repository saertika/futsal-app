<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController; // Cukup pake ini aja Sar

// 1. Halaman Awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Jalur buat nampilin form ke customer
Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// 2. Semua yang butuh LOGIN
Route::middleware(['auth'])->group(function () {
    
    // Dashboard (Dicek Role Admin/Customer di Controller)
    Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('dashboard');

    // Katalog (Customer)
    Route::get('/katalog', function () {
        return view('customer.katalog');
    })->name('customer.katalog');
Route::get('/booking/struk/{id}', [BookingController::class, 'cetakStruk'])->name('booking.struk');
    // RIWAYAT (DIUBAH KE BookingController)
    // Jangan pake CustomerController lagi karena fungsinya ada di BookingController
    // Ganti /riwayat jadi /history biar sama kayak yang lu ketik di browser
Route::get('/history', [BookingController::class, 'history'])->name('customer.history');

    // CRUD Booking & Laporan
    Route::resource('booking', BookingController::class);
    Route::get('/booking-pdf', [BookingController::class, 'downloadPdf'])->name('booking.pdf');
    Route::get('/booking-export', [BookingController::class, 'exportExcel'])->name('booking.export');

    // Profile
    Route::get('/booking/{id}/edit', [BookingController::class, 'edit'])->name('booking.edit');
Route::put('/booking/{id}', [BookingController::class, 'update'])->name('booking.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/booking/{id}/konfirmasi', [BookingController::class, 'konfirmasi'])->name('booking.konfirmasi');
});

require __DIR__.'/auth.php';