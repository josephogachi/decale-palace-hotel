<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\ConferenceHall;
use App\Models\Setting;
use App\Models\MenuItem;
use App\Models\Booking;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Homepage
     */
    public function index()
    {
        $roomsList = Room::where('is_featured', true)
            ->orWhereNull('is_featured') 
            ->latest()
            ->get();

        $conferenceHalls = ConferenceHall::where('is_active', true)
            ->latest()
            ->get();

        $settings = Setting::first() ?: (object) [
            'site_name' => 'Decale Jewel Stone',
            'phone' => '+254 700 000 000',
            'email' => 'info@decalejewelstone.com'
        ];

        return view('welcome', compact('roomsList', 'conferenceHalls', 'settings'));
    }

    /**
     * About Us Page
     */
    public function about()
    {
        $settings = Setting::first() ?: (object) [
            'site_name' => 'Decale Jewel Stone',
            'phone' => '+254 700 000 000',
            'email' => 'info@decalejewelstone.com'
        ];

        return view('about', compact('settings'));
    }

    /**
     * Suites Listing Page
     */
    public function suites()
    {
        $rooms = Room::latest()->get();

        $settings = Setting::first() ?: (object) [
            'site_name' => 'Decale Jewel Stone',
            'phone' => '+254 700 000 000',
            'email' => 'info@decalejewelstone.com'
        ];

        return view('suites', compact('rooms', 'settings'));
    }

    /**
     * Dining & Restaurant Page
     */
    public function dining()
    {
        $menuCategories = MenuItem::where('is_active', true)
            ->get()
            ->groupBy('category');

        $settings = Setting::first() ?: (object) [
            'site_name' => 'Decale Jewel Stone',
            'phone' => '+254 700 000 000',
            'email' => 'info@decalejewelstone.com'
        ];

        return view('dining', compact('menuCategories', 'settings'));
    }

    /**
     * Contact Page
     */
    public function contact()
    {
        $settings = Setting::first() ?: (object) [
            'site_name' => 'Decale Jewel Stone',
            'phone' => '+254 700 000 000',
            'email' => 'info@decalejewelstone.com'
        ];

        return view('contact', compact('settings'));
    }

    /**
     * Dedicated Booking Page
     * Fixed: Renamed $rooms to $roomsList to match Blade requirements
     */
    public function booking(Request $request)
    {
        // Fetch rooms for the dropdown - Named $roomsList to fix the Undefined Variable error
        $roomsList = Room::all();
        
        // Handle pre-selected room from the 'Suites' page
        $selectedRoomId = $request->query('room_id');

        $settings = Setting::first() ?: (object) [
            'site_name' => 'Decale Jewel Stone',
            'phone' => '+254 700 000 000',
            'email' => 'info@decalejewelstone.com',
            'logo' => null
        ];

        return view('booking', compact('roomsList', 'selectedRoomId', 'settings'));
    }

    /**
     * Process Booking Submission
     */
    public function processBooking(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
            'guest_phone' => 'required',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'room_type' => 'required|exists:rooms,id',
        ]);

        // Logic to save to database (Matches your BookingResource fields)
        \App\Models\Booking::create([
            'guest_name' => $validated['guest_name'],
            'guest_email' => $validated['guest_email'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Your reservation request has been received! We will contact you shortly.');
    }
}