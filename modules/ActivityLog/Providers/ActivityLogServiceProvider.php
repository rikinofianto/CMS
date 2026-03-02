<?php

namespace Modules\ActivityLog\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class ActivityLogServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'ActivityLog';
    protected string $moduleNameLower = 'activitylog';

    public function boot(): void
    {
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        $menu = app(AdminMenuService::class);
        $menu->register('activity-log', [
            'label' => 'Log Aktivitas',
            'icon' => 'clock',
            'permission' => 'activity-log.view',
            'priority' => 80,
            'children' => [
                ['label' => 'Semua Aktivitas', 'route' => 'admin.activity-log.index', 'permission' => 'activity-log.view'],
            ],
        ]);
    }

    public function register(): void {}
}
