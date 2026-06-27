<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Generic observer for recording model activity.
 *
 * Logs create, update, and delete actions performed by authenticated
 * admin users into the activity_logs table.
 */
class LogsModelActivity
{
    /**
     * Handle the Model "created" event.
     *
     * @param Model $model
     * @return void
     */
    public function created(Model $model): void
    {
        $this->log('create', $model);
    }

    /**
     * Handle the Model "updated" event.
     *
     * @param Model $model
     * @return void
     */
    public function updated(Model $model): void
    {
        $this->log('update', $model);
    }

    /**
     * Handle the Model "deleted" event.
     *
     * @param Model $model
     * @return void
     */
    public function deleted(Model $model): void
    {
        $this->log('delete', $model);
    }

    /**
     * Logs the specified action to the activity log.
     *
     * Actions triggered by seeders or the CLI are ignored.
     *
     * @param string $action
     * @param Model $model
     * @return void
     */
    private function log(string $action, Model $model): void
    {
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
