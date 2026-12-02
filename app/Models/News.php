<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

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

    protected $hidden = ['excerpt'];

    protected function content(): Attribute
    {
        return Attribute::set(fn (string $content) => [
            'content' => $content,
            'excerpt' => Str::limit(strip_tags($content), 350),
        ]);
    }

    public function scopeCardFields(Builder $query): Builder
    {
        return $query->select('id', 'title', 'slug', 'author', 'excerpt', 'created_at');
    }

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
        return $this->belongsToMany(Tag::class, 'news_tag')->using(NewsTag::class);
    }
}
