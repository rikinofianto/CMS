<?php

namespace Modules\Core\App\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Core\App\Repositories\SettingsRepository;

class SettingsService
{
    protected SettingsRepository $repository;

    protected const CACHE_PREFIX = 'settings.';
    protected const CACHE_TTL = 3600; // 1 hour

    public function __construct(SettingsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember(
            self::CACHE_PREFIX . $key,
            self::CACHE_TTL,
            fn () => $this->repository->get($key, $default)
        );
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $this->repository->set($key, $value, $group);
        Cache::forget(self::CACHE_PREFIX . $key);
        Cache::forget(self::CACHE_PREFIX . 'group.' . $group);
    }

    public function setMany(array $settings, string $group = 'general'): void
    {
        $this->repository->setMany($settings, $group);

        foreach (array_keys($settings) as $key) {
            Cache::forget(self::CACHE_PREFIX . $key);
        }

        Cache::forget(self::CACHE_PREFIX . 'group.' . $group);
    }

    public function getGroup(string $group): array
    {
        return Cache::remember(
            self::CACHE_PREFIX . 'group.' . $group,
            self::CACHE_TTL,
            fn () => $this->repository->getGroup($group)
        );
    }

    public function getSiteName(): string
    {
        return $this->get('general.site_name', config('app.name'));
    }

    public function getLogo(): ?string
    {
        return $this->get('general.logo');
    }

    public function getFavicon(): ?string
    {
        return $this->get('general.favicon');
    }

    public function getWhatsAppNumber(): ?string
    {
        return $this->get('contact.whatsapp');
    }

    public function getSocialLinks(): array
    {
        return [
            'facebook' => $this->get('social.facebook'),
            'instagram' => $this->get('social.instagram'),
            'twitter' => $this->get('social.twitter'),
            'linkedin' => $this->get('social.linkedin'),
            'youtube' => $this->get('social.youtube'),
            'tiktok' => $this->get('social.tiktok'),
        ];
    }
}
