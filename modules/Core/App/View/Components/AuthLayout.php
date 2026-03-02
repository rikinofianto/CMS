<?php

namespace Modules\Core\App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AuthLayout extends Component
{
    public function __construct(
        public string $title = 'Login',
    ) {
    }

    public function render(): View
    {
        return view('core::layouts.auth');
    }
}
