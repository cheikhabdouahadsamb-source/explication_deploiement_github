<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/rooms', [RoomController::class, 'index'])
    ->name('rooms.index');

Route::get('/rooms/{room}', [RoomController::class, 'show'])
    ->name('rooms.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/reservations/{reservation}/invoice', [InvoiceController::class, 'download'])
    ->name('reservations.invoice');

Route::get(
    '/rooms/calendar',
    [RoomController::class, 'calendar']
)->name('rooms.calendar');

Route::middleware('auth')->group(function () {

    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');

    Route::get('/reservations/create/{room}', [ReservationController::class, 'create'])
        ->name('reservations.create');

    Route::post('/reservations', [ReservationController::class, 'store'])
        ->name('reservations.store');

});

require __DIR__.'/auth.php';