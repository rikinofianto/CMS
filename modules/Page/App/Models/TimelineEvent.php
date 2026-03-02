<?php

namespace Modules\Page\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\App\Traits\HasSoftDeleteScope;
use Spatie\Translatable\HasTranslations;

class TimelineEvent extends Model
{
    use HasTranslations;
    use HasSoftDeleteScope;

    protected $fillable = [
        'year',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    public array $translatable = [
        'title',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
