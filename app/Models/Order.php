<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'reference_number',
        'customer_name',
        'phone',
        'pickup_time',
        'total_amount',
        'status'
    ];

    protected $casts = [
        'pickup_time' => 'datetime',
        'total_amount' => 'decimal:2'
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}