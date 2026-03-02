<?php

namespace Modules\Core\App\Contracts;

interface SettingsRepositoryInterface
{
    public function get(string $key, mixed $default = null): mixed;

    public function set(string $key, mixed $value, string $group = 'general', string $type = 'text'): void;

    public function getGroup(string $group): array;

    public function setMany(array $settings, string $group = 'general'): void;

    public function forget(string $key): bool;
}
