<?php

namespace Modules\Notification\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class NotificationServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Notification';
    protected string $moduleNameLower = 'notification';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        $menu = app(AdminMenuService::class);
        $menu->register('notifications', [
            'label' => 'Notifikasi',
            'icon' => 'bell',
            'permission' => 'notifications.view',
            'priority' => 75,
            'children' => [
                ['label' => 'Pusat Notifikasi', 'route' => 'admin.notifications.center', 'permission' => 'notifications.view'],
                ['label' => 'Template', 'route' => 'admin.notification-templates.index', 'permission' => 'notifications.view'],
            ],
        ]);
    }

    public function register(): void {}
}
