<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Step 1: Search for availability and trigger the Modal
     */
    public function checkAvailability(Request $request)
    {
        // The first search form uses 'email'
        $request->validate([
            'email' => 'required|email',
            'check_in' => 'required|date', 
            'check_out' => 'required|date|after:check_in',
            'room_type' => 'required|exists:rooms,id',
            'guests' => 'required|integer|min:1',
        ]);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $roomId = $request->room_type;

        $room = Room::findOrFail($roomId);

        // Check if this specific room category has an available unit
        $availableUnit = $room->units()
            ->where('status', 'available')
            ->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in', '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            })
            ->exists();

        if ($availableUnit) {
            // Found a room! Trigger the Gold Success Modal
            return back()->with([
                'available' => true,
                'inputs' => $request->all(), 
            ]);
        } else {
            // No rooms! Trigger the Dark Error Modal
            return back()->with([
                'error' => 'Sorry, this room type is fully booked for these dates.',
                'inputs' => $request->all(),
            ]);
        }
    }

    /**
     * Step 2: Finalize the booking from the Modal's "Book Room Now" button
     */
    public function store(Request $request)
    {
        // THE FIX: The modal form sends 'guest_email', not 'email'!
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email', 
            'guest_phone' => 'required|string|max:20',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'room_type' => 'required|exists:rooms,id',
        ]);

        $room = Room::findOrFail($request->room_type);
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        // Find the exact physical unit (e.g., Room 102) to lock down
        $availableUnit = $room->units()
            ->where('status', 'available')
            ->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in', '<', $checkOut)
                  ->where('check_out', '>', $checkIn);
            })
            ->first();

        // Safety check just in case someone booked it while they were typing their name
        if (!$availableUnit) {
            return back()->with('error', 'Sorry, this room was just booked by someone else.');
        }

        // Calculate total price
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $nights * $room->price_per_night;

        // Create the booking!
        Booking::create([
            'room_id' => $room->id,
            'room_unit_id' => $availableUnit->id,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_phone' => $request->guest_phone,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
        ]);

        return back()->with('success', "Your reservation is confirmed! You have been assigned Room: {$availableUnit->room_number}");
    }
}