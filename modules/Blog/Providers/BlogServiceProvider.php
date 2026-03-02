<?php

namespace Modules\Blog\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class BlogServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Blog';
    protected string $moduleNameLower = 'blog';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        // Register admin menu items for Blog module
        $menu = app(AdminMenuService::class);
        $menu->register('blog', [
            'label' => 'Blog',
            'icon' => 'newspaper',
            'permission' => 'blog.view',
            'priority' => 50,
            'children' => [
                ['label' => 'Artikel', 'route' => 'admin.posts.index', 'permission' => 'blog.view'],
                ['label' => 'Kategori', 'route' => 'admin.blog-categories.index', 'permission' => 'blog.view'],
                ['label' => 'Tag', 'route' => 'admin.tags.index', 'permission' => 'blog.view'],
            ],
        ]);
    }

    public function register(): void
    {
        //
    }
}
