<?php

namespace Modules\Notification\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\App\Traits\HasSoftDeleteScope;
use Spatie\Translatable\HasTranslations;

class NotificationTemplate extends Model
{
    use HasTranslations;
    use HasSoftDeleteScope;

    protected $fillable = [
        'name', 'slug', 'subject', 'body', 'type', 'event', 'is_active',
    ];

    public array $translatable = ['subject', 'body'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
