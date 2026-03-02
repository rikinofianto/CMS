<?php

namespace Modules\Core\App\Repositories;

use Modules\Core\App\Contracts\SettingsRepositoryInterface;
use Modules\Core\App\Models\Setting;

class SettingsRepository implements SettingsRepositoryInterface
{
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = Setting::byKey($key)->first();

        return $setting ? $setting->value : $default;
    }

    public function set(string $key, mixed $value, string $group = 'general', string $type = 'text'): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'type' => $type,
            ]
        );
    }

    public function getGroup(string $group): array
    {
        return Setting::group($group)
            ->get()
            ->pluck('value', 'key')
            ->toArray();
    }

    public function setMany(array $settings, string $group = 'general'): void
    {
        foreach ($settings as $key => $value) {
            $this->set($key, $value, $group);
        }
    }

    public function forget(string $key): bool
    {
        return (bool) Setting::byKey($key)->delete();
    }
}
