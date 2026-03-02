<?php

namespace Modules\Portfolio\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\App\Traits\HasSlug;
use Modules\Core\App\Traits\HasSoftDeleteScope;
use Spatie\Translatable\HasTranslations;

class PortfolioCategory extends Model
{
    use HasTranslations;
    use HasSlug;
    use HasSoftDeleteScope;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    public array $translatable = [
        'name',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Provide slug source for HasSlug trait which uses $model->title.
     */
    public function getTitleAttribute()
    {
        return $this->name;
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }
}
