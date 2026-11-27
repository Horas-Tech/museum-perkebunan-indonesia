<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'start_date',
        'end_date',
        'time',
        'price',
        'features',
        'contact',
        'description',
        'image',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2',
        'features' => 'array',
    ];

    public function scopeOnCalendar(Builder $query, string $day): Builder
    {
        return $query->where('status', 'active')
            ->where(function (Builder $query) use ($day) {
                $query->where('type', 'permanent')
                    ->orWhere('end_date', '>=', $day)
                    ->orWhere(fn (Builder $query) => $query->whereNull('end_date')
                        ->where(fn (Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '>=', $day)));
            })
            ->orderByRaw('CASE WHEN type = ? AND start_date IS NOT NULL THEN 0 ELSE 1 END', ['special'])
            ->orderByRaw('CASE WHEN type = ? THEN start_date END', ['special'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function dateLabel(): string
    {
        $start = $this->start_date;
        $end = $this->end_date;

        if ($this->type === 'permanent' || !$start) {
            return 'Setiap Hari';
        }

        if (!$end || $start->isSameDay($end)) {
            return $start->translatedFormat('j M Y');
        }

        if ($start->isSameMonth($end)) {
            return $start->format('j') . '–' . $end->translatedFormat('j M Y');
        }

        $startFormat = $start->year === $end->year ? 'j M' : 'j M Y';

        return $start->translatedFormat($startFormat) . ' – ' . $end->translatedFormat('j M Y');
    }

    public function formattedPrice(): string
    {
        if ($this->price === null) {
            return '';
        }

        return number_format($this->price, str_ends_with($this->price, '.00') ? 0 : 2, ',', '.');
    }
}
