<?php

namespace Modules\Service\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\App\Traits\HasSlug;
use Modules\Core\App\Traits\HasSoftDeleteScope;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class CaseStudy extends Model implements HasMedia
{
    use HasTranslations;
    use HasSoftDeleteScope;
    use HasSlug;
    use InteractsWithMedia;

    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'client_name',
        'content',
        'result',
        'sort_order',
        'is_active',
        'published_at',
    ];

    public array $translatable = [
        'title',
        'content',
        'result',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')
            ->singleFile();
    }
}
