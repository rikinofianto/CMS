<?php

namespace Modules\Page\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class PageServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Page';
    protected string $moduleNameLower = 'page';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        // Register admin menu items for Page module
        $menu = app(AdminMenuService::class);
        $menu->register('pages', [
            'label' => 'Halaman',
            'icon' => 'document',
            'permission' => 'pages.view',
            'priority' => 20,
            'children' => [
                ['label' => 'Halaman', 'route' => 'admin.pages.index', 'permission' => 'pages.view'],
                ['label' => 'Tim', 'route' => 'admin.team.index', 'permission' => 'pages.view'],
                ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'permission' => 'pages.view'],
                ['label' => 'Logo Klien', 'route' => 'admin.clients.index', 'permission' => 'pages.view'],
                ['label' => 'Nilai Perusahaan', 'route' => 'admin.values.index', 'permission' => 'pages.view'],
                ['label' => 'Timeline', 'route' => 'admin.timeline.index', 'permission' => 'pages.view'],
                ['label' => 'FAQ', 'route' => 'admin.faq.index', 'permission' => 'pages.view'],
            ],
        ]);
    }

    public function register(): void
    {
        //
    }
}
