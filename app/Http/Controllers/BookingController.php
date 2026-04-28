<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Court;
use App\Models\TimeSlot;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function availability(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);
        $date = $request->date;
        $courts = Court::all();
        $timeSlots = TimeSlot::all();
        $bookings = Booking::where('booking_date', $date)->get();

        $availability = [];

        foreach ($courts as $court) {
            $courtAvailability = [];
            
            foreach ($timeSlots as $slot) {
                
                $isBooked = $bookings->where('court_id', $court->id)
                                     ->where('time_slot_id', $slot->id)
                                     ->count() > 0;
                if($court->id == 1 && $slot->id == 2){
                    Log::info("Court ID: {$court->id}, Time Slot ID: {$slot->id}, Is Booked: " . ($isBooked ? 'Yes' : 'No'));
                }
                $courtAvailability[] = [
                    'time_slot_id' => $slot->id,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'price' => $slot->price,
                    'available' => !$isBooked,
                ];
            }

            $availability[] = [
                'court_id' => $court->id,
                'court_name' => 'Court ' . $court->id,
                'slots' => $courtAvailability,
            ];
        }

        return response()->json([
            'date' => $date,
            'availability' => $availability
        ]);
    }

    public function createBooking(Request $request)
    {
        $request->validate([
            'court_id' => 'required|exists:courts,id',
            'time_slot_id' => 'required|exists:time_slots,id',
            'booking_date' => 'required|date',
        ]);

        $booking = Booking::create([
            'user_id' => $request->user_id,
            'court_id' => $request->court_id,
            'time_slot_id' => $request->time_slot_id,
            'booking_date' => $request->booking_date,
            'total_price' => $request->total_price,
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
