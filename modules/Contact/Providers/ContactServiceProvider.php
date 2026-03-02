<?php

namespace Modules\Contact\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class ContactServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Contact';
    protected string $moduleNameLower = 'contact';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), $this->moduleNameLower);

        // Register admin menu items for Contact module
        $menu = app(AdminMenuService::class);
        $menu->register('contact', [
            'label' => 'Kontak',
            'icon' => 'mail',
            'permission' => 'contact.view',
            'priority' => 60,
            'children' => [
                ['label' => 'Pesan Masuk', 'route' => 'admin.submissions.index', 'permission' => 'contact.view'],
            ],
        ]);
    }

    public function register(): void
    {
        //
    }
}
