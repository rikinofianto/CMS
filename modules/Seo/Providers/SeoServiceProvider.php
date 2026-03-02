<?php

namespace Modules\Seo\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class SeoServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Seo';
    protected string $moduleNameLower = 'seo';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        $menu = app(AdminMenuService::class);
        $menu->register('seo', [
            'label' => 'SEO',
            'icon' => 'search',
            'permission' => 'seo.view',
            'priority' => 70,
            'children' => [
                ['label' => 'Redirect', 'route' => 'admin.redirects.index', 'permission' => 'seo.view'],
                ['label' => 'Sitemap', 'route' => 'admin.sitemap', 'permission' => 'seo.view'],
                ['label' => 'Robots.txt', 'route' => 'admin.robots', 'permission' => 'seo.view'],
                ['label' => 'Schema', 'route' => 'admin.schema', 'permission' => 'seo.view'],
            ],
        ]);
    }

    public function register(): void {}
}
