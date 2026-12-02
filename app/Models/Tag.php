<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public const PUBLIC_FILTER_CACHE_KEY = 'public:news-tags';

    protected $fillable = ['name', 'slug'];

    public function news()
    {
        return $this->belongsToMany(News::class, 'news_tag')->using(NewsTag::class);
    }
}
