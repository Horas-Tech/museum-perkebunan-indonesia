<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'session_id',
        'ip_address',
        'visited_date',
        'visited_hour',
    ];

    protected $casts = [
        'visited_date' => 'date',
    ];
}
