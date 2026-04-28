<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\TimeSlotController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;


Route::get('/bookings/availability', [BookingController::class, 'availability']);
Route::post('/bookings/reservation', [BookingController::class, 'createBooking']);
Route::apiResource('courts', CourtController::class);
Route::apiResource('time-slots', TimeSlotController::class);
Route::apiResource('bookings', BookingController::class);
Route::apiResource('payments', PaymentController::class);
// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/bookings/availability', [BookingController::class, 'availability']);
    
//     Route::apiResource('courts', CourtController::class);
//     Route::apiResource('time-slots', TimeSlotController::class);
//     Route::apiResource('bookings', BookingController::class);
//     Route::apiResource('payments', PaymentController::class);
// });

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('user-profile', [AuthController::class, 'profile']);
    Route::post('logout', [AuthController::class, 'logout']);
});

