<?php

namespace Modules\Core\App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

trait HasSoftDeleteScope
{
    use SoftDeletes;

    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    public static function purgeOldTrash(int $days = 30): int
    {
        return static::onlyTrashed()
            ->where('deleted_at', '<=', Carbon::now()->subDays($days))
            ->forceDelete();
    }
}
