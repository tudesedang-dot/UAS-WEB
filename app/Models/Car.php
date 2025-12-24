<?php

namespace App\Models;

use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand', 'model', 'year', 'price', 'type', 'fuel', 
        'transmission', 'horsepower', 'acceleration', 'top_speed', 
        'description', 'features', 'images', 'colors', 
        'specifications', 'highlights'
    ];

    protected $casts = [
        'features' => 'array',
        'images' => 'array',
        'colors' => 'array',
        'specifications' => 'array',
        'highlights' => 'array',
    ];
}