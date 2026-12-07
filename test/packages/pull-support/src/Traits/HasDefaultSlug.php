<?php

namespace Pull\Support\Traits;

use Illuminate\Support\Str;

/**
 * STUB of the real pull/support trait: slug from name, made unique with a numeric suffix.
 */
trait HasDefaultSlug
{
    public static function bootHasDefaultSlug(): void
    {
        static::creating(function ($model): void {
            if (empty($model->slug)) {
                $model->generateSlug();
            }
        });
    }

    public function generateSlug(): static
    {
        $base = Str::slug((string) $this->name);
        $slug = $base;
        $i = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $this->slug = $slug;

        return $this;
    }
}
