<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileVisionMission extends Model
{
    protected $fillable = [
        'vision',
        'missions',
    ];

    protected $casts = [
        'missions' => 'array',
    ];
}
