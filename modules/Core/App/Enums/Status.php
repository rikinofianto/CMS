<?php

namespace Modules\Core\App\Enums;

enum Status: string
{
    case Published = 'published';
    case Draft = 'draft';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Published => 'Published',
            self::Draft => 'Draft',
            self::Archived => 'Archived',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Published => 'green',
            self::Draft => 'yellow',
            self::Archived => 'gray',
        };
    }
}
