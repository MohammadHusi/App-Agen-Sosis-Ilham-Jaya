<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'delivery_method',
        'total_amount',
        'items',
        'payment_status',
        'order_status',
        'payment_method',
        'snap_token',
        'paid_at',
    ];

    protected $casts = [
        'total_amount' => 'float',
        'items' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
