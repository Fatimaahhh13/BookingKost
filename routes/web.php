<?php

use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Kategori dan Kota
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/city/{slug}', [CityController::class, 'show'])->name('city.show');

// Pencarian Kos
Route::get('/find-kos', [BoardingHouseController::class, 'find'])->name('find-kos');
Route::get('/find-result', [BoardingHouseController::class, 'findResults'])->name('find-kos.result');
Route::get('/boarding-house/{slug}', [BoardingHouseController::class, 'show'])->name('boarding-house.show');
Route::get('/boarding-house/{slug}/rooms', [BoardingHouseController::class, 'rooms'])->name('boarding-house.rooms');

// Proses Booking & Checkout
Route::post('/boarding-house/booking/{slug}', [BookingController::class, 'booking'])->name('booking');
Route::get('/boarding-house/booking/{slug}/information', [BookingController::class, 'information'])->name('booking.information');
Route::post('/boarding-house/booking/{slug}/information/save', [BookingController::class, 'saveInformation'])->name('booking.information.save');
Route::get('/boarding-house/booking/{slug}/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
Route::post('/boarding-house/booking/{slug}/payment', [BookingController::class, 'payment'])->name('booking.payment');
Route::get('/boarding-house/booking/success', [BookingController::class, 'success'])->name('booking.success');

// Cek Detail Booking (Halaman yang Anda buat sebelumnya)
Route::get('/check-booking', [BookingController::class, 'check'])->name('check-booking');
Route::post('/check-booking', [BookingController::class, 'show'])->name('check-booking.show');

// --- PENTING: ROUTE UNTUK MIDTRANS NOTIFICATION ---
// Rute ini yang akan mengubah status 'pending' menjadi 'success' di database secara otomatis
Route::post('/booking/notification', [BookingController::class, 'paymentNotification'])->name('booking.notification');

// Storage Private (Jika diperlukan)
Route::get('/storage/private/{path}', function ($path) {
    if (!Storage::exists($path)) {
        abort(404);
    }
    return response()->file(storage_path('app/private/' . $path));
})->where('path', '.*')->name('private.storage');