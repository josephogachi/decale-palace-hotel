<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'price_per_night',
        'previous_price_per_night',
        'description',
        'images',
        'amenities', 
        'is_featured',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'price_per_night' => 'decimal:2',
        'previous_price_per_night' => 'decimal:2',
    ];

    /**
     * Relationship: The Room (Category) has many physical Room Units.
     * (e.g., "Superior Room" has Unit 201, Unit 202, etc.)
     */
    public function units(): HasMany
    {
        // Eloquent will automatically look for 'room_id' on the RoomUnit table
        return $this->hasMany(RoomUnit::class);
    }

    /**
     * Relationship: A room category can be associated with many bookings.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
    
    /**
     * Helper: Check total availability count for a specific category.
     * Can be accessed via $room->available_units_count
     */
    public function getAvailableUnitsCountAttribute(): int
    {
        return $this->units()->where('status', 'available')->count();
    }
}