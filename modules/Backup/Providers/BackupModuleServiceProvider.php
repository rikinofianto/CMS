<?php

namespace Modules\Backup\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class BackupModuleServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Backup';
    protected string $moduleNameLower = 'backup';

    public function boot(): void
    {
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        $menu = app(AdminMenuService::class);
        $menu->register('backup', [
            'label' => 'Sistem',
            'icon' => 'cog',
            'permission' => 'backup.view',
            'priority' => 90,
            'children' => [
                ['label' => 'Backup', 'route' => 'admin.backup.index', 'permission' => 'backup.view'],
                ['label' => 'Maintenance', 'route' => 'admin.maintenance', 'permission' => 'backup.view'],
                ['label' => 'Artisan', 'route' => 'admin.artisan', 'permission' => 'backup.view'],
            ],
        ]);
    }

    public function register(): void {}
}
