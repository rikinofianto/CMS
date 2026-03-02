<?php

namespace Modules\Core\App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $source = $model->title;

                // Support translatable (JSON) source field
                if (is_array($source) || is_object($source)) {
                    $source = is_array($source)
                        ? ($source[app()->getLocale()] ?? reset($source))
                        : ($source->{app()->getLocale()} ?? '');
                }

                $slug = Str::slug($source);
                $originalSlug = $slug;
                $counter = 1;

                while (static::withoutGlobalScopes()->where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                $model->slug = $slug;
            }
        });
    }
}
