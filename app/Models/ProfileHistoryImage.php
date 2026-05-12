<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileHistoryImage extends Model
{
    protected $fillable = [
        'image',
        'caption',
    ];
}
