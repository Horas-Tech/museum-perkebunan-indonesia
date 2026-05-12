<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsSubsection extends Model
{
    protected $fillable = [
        'news_id',
        'title',
        'content',
        'sort_order',
    ];

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
