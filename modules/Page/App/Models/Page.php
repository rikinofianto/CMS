<?php

namespace Modules\Page\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\App\Enums\Status;
use Modules\Core\App\Traits\HasSlug;
use Modules\Core\App\Traits\HasSoftDeleteScope;
use Modules\Core\App\Traits\Publishable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Page extends Model implements HasMedia
{
    use HasTranslations;
    use HasSoftDeleteScope;
    use HasSlug;
    use Publishable;
    use InteractsWithMedia;

    protected $fillable = [
        'slug',
        'template',
        'title',
        'subtitle',
        'content',
        'meta_title',
        'meta_description',
        'status',
        'sort_order',
        'is_system',
        'published_at',
    ];

    public array $translatable = [
        'title',
        'subtitle',
        'content',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'status' => Status::class,
            'is_system' => 'boolean',
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort_order');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')
            ->singleFile();
    }

    protected static function booted(): void
    {
        static::deleting(function (Page $page) {
            if ($page->is_system && !$page->isForceDeleting()) {
                throw new \Exception('Halaman sistem tidak dapat dihapus.');
            }
        });
    }
}
