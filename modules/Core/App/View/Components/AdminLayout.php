<?php

namespace Modules\Core\App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Modules\Core\App\Services\AdminMenuService;

class AdminLayout extends Component
{
    public array $menuItems;

    public function __construct(
        public string $title = 'Dashboard',
    ) {
        $this->menuItems = app(AdminMenuService::class)->getItems();
    }

    public function render(): View
    {
        return view('core::layouts.admin');
    }
}
