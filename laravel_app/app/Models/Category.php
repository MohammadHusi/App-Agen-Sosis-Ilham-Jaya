<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'image_url',
        'color',
        'count',
        'sort_order',
        'is_active',
    ];
}
