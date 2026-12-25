<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderInquiry extends Model
{
    protected $fillable = [
        'order_no',
        'customer_name',
        'customer_phone',
        'customer_address',
        'items_summary',
        'total_amount',
        'source',
        'status',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'float',
    ];
}
