<?php

namespace Modules\Seo\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\App\Traits\HasSoftDeleteScope;

class Redirect extends Model
{
    use HasSoftDeleteScope;

    protected $fillable = [
        'source_url', 'target_url', 'status_code', 'is_active', 'hits_count',
    ];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'is_active' => 'boolean',
            'hits_count' => 'integer',
        ];
    }

    public function incrementHits(): void
    {
        $this->increment('hits_count');
    }
}
