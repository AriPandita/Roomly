<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::get('dashboard', [BookingController::class, 'list'])->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('booking')->group(function () {
        Route::get('/create', [BookingController::class, 'create'])->name('booking.create');
        Route::post('/post', [BookingController::class, 'store'])->name('booking.store');
        Route::put('/update/{id}', [BookingController::class, 'update'])->name('booking.update');
        Route::put('/status/{id}', [BookingController::class, 'updateStatus'])->name('booking.status');
        Route::delete('/delete/{id}', [BookingController::class, 'delete'])->name('booking.delete');
    });

    Route::prefix('user-booking')->group(function () {
        Route::get('/', [UserBookingController::class, 'index'])->name('user-booking.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::prefix('room')->group(function () {
            Route::get('/', [RoomController::class, 'index'])->name('room.index');
            Route::post('/create', [RoomController::class, 'post'])->name('room.create');
            Route::put('/update/{id}', [RoomController::class, 'update'])->name('room.update');
            Route::delete('/delete/{id}', [RoomController::class, 'delete'])->name('room.delete');
            Route::get('/checkin/{room}', [RoomController::class, 'scanQR'])->name('scan.qr');
        });

        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('users.index');
            Route::post('/create', [UserController::class, 'store'])->name('users.store');
            Route::put('/update/{id}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('users.delete');
        });
    });
});
