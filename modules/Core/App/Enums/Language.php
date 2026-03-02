<?php

namespace Modules\Core\App\Enums;

enum Language: string
{
    case Indonesian = 'id';
    case English = 'en';

    public function label(): string
    {
        return match ($this) {
            self::Indonesian => 'Bahasa Indonesia',
            self::English => 'English',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
