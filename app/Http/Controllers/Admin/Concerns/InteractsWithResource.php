<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Trait InteractsWithResource
 *
 * Provides common resource interaction methods such as slug generation and file handling.
 */
trait InteractsWithResource
{
    /**
     * Build a unique slug for the given model.
     *
     * Derives it from $given (or falls back to $source) and appends -2, -3, etc. on collision.
     *
     * @param class-string<Model> $modelClass
     * @param string $source
     * @param string|null $given
     * @param int|null $ignoreId
     * @return string
     */
    protected function uniqueSlug(string $modelClass, string $source, ?string $given = null, ?int $ignoreId = null): string
    {
        $base = Str::slug($given ?: $source) ?: 'item';
        $slug = $base;
        $i = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /**
     * Store an uploaded file on the public disk.
     *
     * Deletes the old file if a path is provided. Returns the newly stored path,
     * or the old path when no new file was uploaded.
     *
     * @param Request $request
     * @param string $field
     * @param string $folder
     * @param string|null $old
     * @return string|null
     */
    protected function storeFile(Request $request, string $field, string $folder, ?string $old = null): ?string
    {
        if ($request->hasFile($field)) {
            if ($old) {
                Storage::disk('public')->delete($old);
            }

            return $request->file($field)->store($folder, 'public');
        }

        return $old;
    }
}
