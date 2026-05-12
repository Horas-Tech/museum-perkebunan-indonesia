<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        if (!auth()->check()) return;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'target_type' => get_class($model),
            'target_id' => $model->id,
            'description' => auth()->user()->full_name . ' menambahkan ' . class_basename($model) . ': ' . ($model->name ?? $model->title ?? $model->id),
            'new_values' => $model->toArray(),
        ]);
    }

    public function updated(Model $model): void
    {
        if (!auth()->check()) return;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'target_type' => get_class($model),
            'target_id' => $model->id,
            'description' => auth()->user()->full_name . ' mengubah ' . class_basename($model) . ': ' . ($model->name ?? $model->title ?? $model->id),
            'old_values' => $model->getOriginal(),
            'new_values' => $model->getChanges(),
        ]);
    }

    public function deleted(Model $model): void
    {
        if (!auth()->check()) return;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'target_type' => get_class($model),
            'target_id' => $model->id,
            'description' => auth()->user()->full_name . ' menghapus ' . class_basename($model) . ': ' . ($model->name ?? $model->title ?? $model->id),
            'old_values' => $model->toArray(),
        ]);
    }
}
