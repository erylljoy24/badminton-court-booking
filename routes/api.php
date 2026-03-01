<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('courts', CourtController::class);
Route::apiResource('time-slots', TimeSlotController::class);
Route::apiResource('bookings', BookingController::class);
Route::apiResource('payments', PaymentController::class);