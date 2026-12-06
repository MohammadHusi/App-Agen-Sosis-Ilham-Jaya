<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category_slug',
        'category_name',
        'weight',
        'regular_price',
        'promo_price',
        'wholesale_note',
        'temp_badge',
        'highlight_badge',
        'stock_badge',
        'stock_status',
        'rating',
        'review_count',
        'image_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'regular_price' => 'float',
        'promo_price' => 'float',
        'rating' => 'float',
        'review_count' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
