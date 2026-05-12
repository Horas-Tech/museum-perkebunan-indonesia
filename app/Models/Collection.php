<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Collection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'category_id',
        'description',
        'image',
        'view_count',
    ];

    public function category()
    {
        return $this->belongsTo(CollectionCategory::class, 'category_id');
    }
}
