<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'quote',
        'content',
        'share_count',
        'view_count',
    ];

    public function images()
    {
        return $this->hasMany(NewsImage::class);
    }

    public function subsections()
    {
        return $this->hasMany(NewsSubsection::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'news_tag');
    }
}
