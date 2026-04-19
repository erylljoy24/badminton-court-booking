<?php

namespace App\Http\Controllers;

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

                $courtAvailability[] = [
                    'time_slot_id' => $slot->id,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                    'price' => $slot->price,
                    'available' => $isBooked,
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
