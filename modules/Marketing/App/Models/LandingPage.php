<?php

namespace Modules\Marketing\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Core\App\Traits\HasSlug;
use Spatie\Translatable\HasTranslations;

class LandingPage extends Model
{
    use SoftDeletes, HasTranslations, HasSlug;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'blocks',
        'is_active',
        'published_at',
    ];

    public array $translatable = ['title', 'description'];

    protected $casts = [
        'blocks' => 'array',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublished($query)
    {
        return $query->active()->where('published_at', '<=', now());
    }
}
