<?php

namespace Modules\Service\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class ServiceModuleServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Service';
    protected string $moduleNameLower = 'service';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        // Register admin menu items for Service module
        $menu = app(AdminMenuService::class);
        $menu->register('services', [
            'label' => 'Layanan',
            'icon' => 'briefcase',
            'permission' => 'services.view',
            'priority' => 30,
            'children' => [
                ['label' => 'Layanan', 'route' => 'admin.services.index', 'permission' => 'services.view'],
                ['label' => 'Kategori', 'route' => 'admin.service-categories.index', 'permission' => 'services.view'],
                ['label' => 'Studi Kasus', 'route' => 'admin.case-studies.index', 'permission' => 'services.view'],
            ],
        ]);
    }

    public function register(): void
    {
        //
    }
}
