<?php

namespace Modules\Marketing\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class MarketingServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Marketing';
    protected string $moduleNameLower = 'marketing';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        $menu = app(AdminMenuService::class);
        $menu->register('marketing', [
            'label' => 'Marketing',
            'icon' => 'megaphone',
            'permission' => 'marketing.view',
            'priority' => 60,
            'children' => [
                ['label' => 'Popup', 'route' => 'admin.popups.index', 'permission' => 'marketing.view'],
                ['label' => 'Banner', 'route' => 'admin.banners.index', 'permission' => 'marketing.view'],
                ['label' => 'Leads', 'route' => 'admin.leads.index', 'permission' => 'marketing.view'],
                ['label' => 'Landing Page', 'route' => 'admin.landing-pages.index', 'permission' => 'marketing.view'],
            ],
        ]);
    }

    public function register(): void {}
}
