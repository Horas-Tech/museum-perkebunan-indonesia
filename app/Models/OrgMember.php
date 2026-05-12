<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrgMember extends Model
{
    protected $fillable = [
        'name',
        'position_title',
        'photo',
        'position_number',
        'is_staff',
        'staff_division',
        'staff_count',
        'details',
    ];

    protected $casts = [
        'is_staff' => 'boolean',
    ];
}
