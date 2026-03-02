<?php

namespace Modules\Core\App\Traits;

use Modules\Core\App\Enums\Status;

trait Publishable
{
    public function scopePublished($query)
    {
        return $query->where('status', Status::Published);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', Status::Draft);
    }

    public function isPublished(): bool
    {
        return $this->status === Status::Published;
    }

    public function publish(): bool
    {
        return $this->update(['status' => Status::Published]);
    }

    public function unpublish(): bool
    {
        return $this->update(['status' => Status::Draft]);
    }
}
