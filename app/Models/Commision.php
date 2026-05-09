<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commision extends Model
{
    protected $fillable = [
        'manager_id',
        'sale_id',
        'percentage',
        'amount',
        'status_order_delivery',
        'earned_at',
        'paid_at',
    ];
}
