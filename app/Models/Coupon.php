<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $casts = [
        'expires_at' => 'date',
        'is_active' => 'boolean',
        'discount' => 'decimal:2',
    ];
}
