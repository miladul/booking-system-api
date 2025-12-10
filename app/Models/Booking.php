<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
        'date',
        'time_slot',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
