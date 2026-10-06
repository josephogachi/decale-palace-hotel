<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Hotel Inventory Management</h1>

    {{-- Room Categories Table --}}
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100 uppercase text-xs font-semibold">
                <tr>
                    <th class="p-4">Category</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Units</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr class="border-t">
                    <td class="p-4 font-bold">{{ $room->name }}</td>
                    <td class="p-4">${{ number_休憩_per_night }}</td>
                    <td class="p-4">
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                            {{ $room->units_count }} Units
                        </span>
                    </td>
                    <td class="p-4">
                        {{-- Quick Form to Add Room Numbers --}}
                        <form action="{{ route('admin.rooms.add-units', $room->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="room_numbers" placeholder="e.g. 201, 202" class="border p-1 text-sm rounded">
                            <button class="bg-green-600 text-white px-3 py-1 rounded text-xs">+ Add</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>