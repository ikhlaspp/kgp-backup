<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait InteractsWithResource
{
    /**
     * Build a unique slug for the given model, deriving it from $given (or
     * falling back to $source) and appending -2, -3… on collision.
     *
     * @param  class-string<Model>  $modelClass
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
     * Store an uploaded file on the public disk, deleting the old one if given.
     * Returns the stored path, or the old path when no new file was sent.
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
