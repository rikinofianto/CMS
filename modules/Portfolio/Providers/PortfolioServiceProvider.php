<?php

namespace Modules\Portfolio\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class PortfolioServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Portfolio';
    protected string $moduleNameLower = 'portfolio';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        // Register admin menu items for Portfolio module
        $menu = app(AdminMenuService::class);
        $menu->register('portfolio', [
            'label' => 'Portfolio',
            'icon' => 'photo',
            'permission' => 'portfolio.view',
            'priority' => 40,
            'children' => [
                ['label' => 'Semua Portfolio', 'route' => 'admin.portfolio.index', 'permission' => 'portfolio.view'],
                ['label' => 'Kategori', 'route' => 'admin.portfolio-categories.index', 'permission' => 'portfolio.view'],
            ],
        ]);
    }

    public function register(): void
    {
        //
    }
}
