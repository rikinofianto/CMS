<?php

namespace Modules\Page\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\App\Traits\HasSoftDeleteScope;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model implements HasMedia
{
    use HasTranslations;
    use HasSoftDeleteScope;
    use InteractsWithMedia;

    protected $fillable = [
        'author_name',
        'author_position',
        'company',
        'content',
        'rating',
        'sort_order',
        'is_active',
    ];

    public array $translatable = [
        'content',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')
            ->singleFile();
    }
}
