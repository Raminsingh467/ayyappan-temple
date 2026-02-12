<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'temple_id', 
        'name',
        'phone',
        'amount',
        'payment_id',
        'order_id',
        'status'
    ];
}
