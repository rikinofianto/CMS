<?php

namespace Modules\Core\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\Core\App\Contracts\SettingsRepositoryInterface;
use Modules\Core\App\Repositories\SettingsRepository;
use Modules\Core\App\Services\AdminMenuService;
use Modules\Core\App\Services\SettingsService;
use Modules\Core\App\View\Components\AdminLayout;
use Modules\Core\App\View\Components\PublicLayout;
use Modules\Core\App\View\Components\AuthLayout;

class CoreServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Core';
    protected string $moduleNameLower = 'core';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        Blade::componentNamespace('Modules\\Core\\App\\View\\Components', $this->moduleNameLower);

        Blade::component('admin-layout', AdminLayout::class);
        Blade::component('public-layout', PublicLayout::class);
        Blade::component('auth-layout', AuthLayout::class);

        // Register admin menu items for Core module
        $menu = app(AdminMenuService::class);
        $menu->register('dashboard', [
            'label' => 'Dashboard',
            'icon' => 'home',
            'route' => 'admin.dashboard',
            'permission' => null,
            'priority' => 0,
        ]);
        $menu->register('settings', [
            'label' => 'Pengaturan',
            'icon' => 'cog',
            'permission' => 'settings.manage',
            'priority' => 90,
            'children' => [
                ['label' => 'Umum', 'route' => 'admin.settings.general', 'permission' => 'settings.manage'],
                ['label' => 'Kontak', 'route' => 'admin.settings.contact', 'permission' => 'settings.manage'],
                ['label' => 'Media Sosial', 'route' => 'admin.settings.social', 'permission' => 'settings.manage'],
            ],
        ]);
        $menu->register('users', [
            'label' => 'Pengguna',
            'icon' => 'users',
            'permission' => 'users.view',
            'priority' => 80,
            'children' => [
                ['label' => 'Semua Pengguna', 'route' => 'admin.users.index', 'permission' => 'users.view'],
                ['label' => 'Role & Izin', 'route' => 'admin.roles.index', 'permission' => 'roles.manage'],
            ],
        ]);
    }

    public function register(): void
    {
        $this->app->singleton(AdminMenuService::class);
        $this->app->singleton(SettingsService::class);
        $this->app->bind(SettingsRepositoryInterface::class, SettingsRepository::class);
    }
}
