<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Observer generik (Task 4.5): mencatat create/update/delete model konten
 * ke activity_logs saat dilakukan oleh admin yang sedang login.
 */
class LogsModelActivity
{
    public function created(Model $model): void
    {
        $this->log('create', $model);
    }

    public function updated(Model $model): void
    {
        $this->log('update', $model);
    }

    public function deleted(Model $model): void
    {
        $this->log('delete', $model);
    }

    private function log(string $action, Model $model): void
    {
        // Hanya catat aksi admin panel; seeder/proses CLI tidak dicatat.
        if (! Auth::check() || app()->runningInConsole()) {
            return;
        }

        $resource = Str::snake(class_basename($model));
        $label = $model->getAttribute('title')
            ?? $model->getAttribute('name')
            ?? $model->getAttribute('question')
            ?? $model->getAttribute('key')
            ?? ('#'.$model->getKey());

        ActivityLog::record(
            "{$resource}_{$action}",
            ucfirst($action)." {$resource}: {$label}",
            Auth::id(),
        );
    }
}
