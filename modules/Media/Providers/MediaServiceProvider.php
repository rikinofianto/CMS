<?php

namespace Modules\Media\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\App\Services\AdminMenuService;

class MediaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('Media', 'database/migrations'));
        $this->loadViewsFrom(module_path('Media', 'resources/views'), 'media');

        app(AdminMenuService::class)->register('media', [
            'label' => 'Media',
            'icon' => 'photo',
            'route' => 'admin.media.index',
            'permission' => 'media.view',
            'priority' => 15,
        ]);
    }

    public function register(): void {}
}
