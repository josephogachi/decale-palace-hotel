<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConferenceHall extends Model
{
    protected $fillable = ['name', 'image_url', 'capacity', 'description', 'features', 'is_active'];

    protected $casts = [
        'features' => 'array', // Crucial for the bullet points loop
    ];
}