<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['name', 'category', 'description', 'price', 'image', 'tags', 'is_active'];

    protected $casts = [
        'tags' => 'array',
        'is_active' => 'boolean'
    ];
}