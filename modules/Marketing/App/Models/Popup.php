<?php

namespace Modules\Marketing\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Popup extends Model
{
    use SoftDeletes, HasTranslations;

    protected $fillable = [
        'title',
        'content',
        'trigger_type',
        'trigger_value',
        'position',
        'start_date',
        'end_date',
        'is_active',
        'show_once',
        'impressions',
        'clicks',
    ];

    public array $translatable = ['title', 'content'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'show_once' => 'boolean',
        'impressions' => 'integer',
        'clicks' => 'integer',
    ];

    public function isScheduled(): bool
    {
        $now = now();
        if ($this->start_date && $now->lt($this->start_date)) return false;
        if ($this->end_date && $now->gt($this->end_date)) return false;
        return true;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeScheduled($query)
    {
        $now = now();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
        });
    }
}
