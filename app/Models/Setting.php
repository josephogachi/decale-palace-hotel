<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'logo', 
        'hero_slides', 
        'hotel_email', 
        'hotel_phone', 
        'address',
        'breakfast_menu',
        'lunch_menu',
        'dinner_menu'
    ];

    /**
     * THE FIX: This tells Laravel to handle the multiple hero_slides as an array.
     */
    protected $casts = [
        'hero_slides' => 'array',
    ];
}