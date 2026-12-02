<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AuditObserver
{
    private const IGNORED_UPDATE_FIELDS = [
        'view_count',
        'share_count',
        'updated_at',
        'remember_token',
    ];

    public function created(Model $model): void
    {
        if (!auth()->check()) return;

        AuditLog::create([
            'user_id' => auth()->id(),
            'actor_name' => auth()->user()->full_name,
            'actor_role' => auth()->user()->role,
            'action' => 'created',
            'target_type' => get_class($model),
            'target_id' => $model->id,
            'description' => auth()->user()->full_name . ' menambahkan ' . class_basename($model) . ': ' . $this->resolveLabel($model),
            'new_values' => $model->toArray(),
        ]);
    }

    public function updated(Model $model): void
    {
        if (!auth()->check()) return;

        $hidden = $model->getHidden();
        $changes = Arr::except($model->getChanges(), $hidden);

        // Ignore background counter increments (view_count / share_count)
        if (empty(array_diff(array_keys($changes), self::IGNORED_UPDATE_FIELDS))) {
            return;
        }

        $original = Arr::only(
            Arr::except($model->getOriginal(), $hidden),
            array_keys($changes)
        );

        AuditLog::create([
            'user_id' => auth()->id(),
            'actor_name' => auth()->user()->full_name,
            'actor_role' => auth()->user()->role,
            'action' => 'updated',
            'target_type' => get_class($model),
            'target_id' => $model->id,
            'description' => auth()->user()->full_name . ' mengubah ' . class_basename($model) . ': ' . $this->resolveLabel($model),
            'old_values' => $original,
            'new_values' => $changes,
        ]);
    }

    public function deleted(Model $model): void
    {
        if (!auth()->check()) return;

        AuditLog::create([
            'user_id' => auth()->id(),
            'actor_name' => auth()->user()->full_name,
            'actor_role' => auth()->user()->role,
            'action' => 'deleted',
            'target_type' => get_class($model),
            'target_id' => $model->id,
            'description' => auth()->user()->full_name . ' menghapus ' . class_basename($model) . ': ' . $this->resolveLabel($model),
            'old_values' => $model->toArray(),
        ]);
    }

    private function resolveLabel(Model $model): string
    {
        return (string) (
            $model->name
            ?? $model->title
            ?? $model->full_name
            ?? $model->staff_division
            ?? $model->position_title
            ?? $model->caption
            ?? $model->year
            ?? $model->id
        );
    }
}
