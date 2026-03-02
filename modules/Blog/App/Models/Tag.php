<?php

namespace Modules\Blog\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Core\App\Traits\HasSlug;
use Spatie\Translatable\HasTranslations;

class Tag extends Model
{
    use HasTranslations;
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
    ];

    public array $translatable = [
        'name',
    ];

    /**
     * Provide slug source for HasSlug trait which uses $model->title.
     */
    public function getTitleAttribute()
    {
        return $this->name;
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_tag');
    }
}
