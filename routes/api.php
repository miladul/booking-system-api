<?php

use App\Http\Controllers\Api\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('time-slots', [BookingController::class, 'timeSlots']);
Route::post('bookings', [BookingController::class, 'store']);
