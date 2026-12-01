<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Admin (Tipe Kamar, Kelola Kamar, Laporan API)
    Route::middleware('admin')->group(function () {
        Route::resource('room-types', RoomTypeController::class)->except(['show']);
        Route::resource('rooms', RoomController::class)->except(['index', 'show']);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // Dapat diakses Admin maupun Petugas
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::resource('guests', GuestController::class)->except(['show']);

    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('/bookings/{booking}/checkin', [BookingController::class, 'checkin'])->name('bookings.checkin');
    Route::patch('/bookings/{booking}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});