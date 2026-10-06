<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomUnit;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // List all categories and their units
    public function index()
    {
        $rooms = Room::withCount('units')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    // Store a new Room Category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_night' => 'required|numeric',
            'description' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle Image Uploads (logic for storing paths)
        $imagePaths = [];
        if($request->hasFile('images')) {
            foreach($request->file('images') as $image) {
                $imagePaths[] = $image->store('rooms', 'public');
            }
        }

        Room::create(array_merge($validated, ['images' => $imagePaths]));

        return back()->with('success', 'Room Category Created!');
    }

    // The "Bulk Add" Logic for Room Numbers
    public function addUnits(Request $request, Room $room)
    {
        $request->validate([
            'room_numbers' => 'required|string', // Input like: "201, 202, 203"
        ]);

        $numbers = explode(',', $request->room_numbers);

        foreach ($numbers as $number) {
            RoomUnit::firstOrCreate([
                'room_id' => $room->id,
                'room_number' => trim($number),
                'status' => 'available'
            ]);
        }

        return back()->with('success', count($numbers) . ' Units added to ' . $room->name);
    }
}