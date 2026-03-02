<?php

namespace Modules\Contact\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\App\Traits\HasSoftDeleteScope;

class FormSubmission extends Model
{
    use HasSoftDeleteScope;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'source_page',
        'ip_address',
        'user_agent',
        'status',
        'notes',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeRead($query)
    {
        return $query->where('status', 'read');
    }

    public function scopeReplied($query)
    {
        return $query->where('status', 'replied');
    }

    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }
}
