<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileAchievement extends Model
{
    protected $fillable = [
        'year',
        'title',
        'description',
        'image',
        'category',
    ];
}
