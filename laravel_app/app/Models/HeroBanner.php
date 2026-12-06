<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'tagline',
        'badge_top_right',
        'badge_type',
        'rating_text',
        'price',
        'image_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
