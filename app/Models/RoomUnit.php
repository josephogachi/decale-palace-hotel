<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomUnit extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'room_id',      // Foreign key to the Room Category (e.g., Superior)
        'room_number',  // The actual number (e.g., "201", "304B")
        'status',       // available, maintenance, out_of_order
    ];

    /**
     * Relationship: A Room Unit belongs to one Room Category.
     * Renamed to room() so Filament and Eloquent can auto-detect the inverse relationship.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Relationship: A specific Room Unit can have many bookings over time.
     * Use this to check availability for specific dates.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'room_unit_id');
    }

    /**
     * Scope: Quickly filter for units that are physically ready for guests.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}