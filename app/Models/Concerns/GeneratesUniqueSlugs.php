<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

trait GeneratesUniqueSlugs
{
    /**
     * Build a slug from the given text that no other record uses yet.
     *
     * Soft-deleted records are included, because the unique index on the
     * slug column still applies to them.
     */
    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        $slug = $base;

        for ($counter = 1; static::slugIsTaken($slug, $ignoreId); $counter++) {
            $slug = $base.'-'.$counter;
        }

        return $slug;
    }

    protected static function slugIsTaken(string $slug, ?int $ignoreId): bool
    {
        $query = in_array(SoftDeletes::class, class_uses_recursive(static::class), true)
            ? static::withTrashed()
            : static::query();

        return $query
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
