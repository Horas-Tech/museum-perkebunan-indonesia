<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'operating_hours',
        'phone',
        'facilities',
        'map_embed',
    ];

    protected $casts = [
        'facilities' => 'array',
    ];
}
