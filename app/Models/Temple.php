<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Temple extends Model
{
    protected $fillable = [
        'name_tamil',
        'name_english',
        'address',
        'phone'
    ];
}
 