<?php

namespace Modules\Core\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Models\User;

#[Layout('core::layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function getTotalUsersProperty(): int
    {
        return User::count();
    }

    public function getTotalPagesProperty(): int
    {
        // Placeholder - will be implemented when Pages module is available
        if (class_exists(\Modules\Page\App\Models\Page::class)) {
            return \Modules\Page\App\Models\Page::count();
        }

        return 0;
    }

    public function getTotalArticlesProperty(): int
    {
        // Placeholder - will be implemented when Blog module is available
        if (class_exists(\Modules\Blog\App\Models\Article::class)) {
            return \Modules\Blog\App\Models\Article::count();
        }

        return 0;
    }

    public function getTotalMessagesProperty(): int
    {
        // Placeholder - will be implemented when Contact module is available
        if (class_exists(\Modules\Contact\App\Models\Message::class)) {
            return \Modules\Contact\App\Models\Message::count();
        }

        return 0;
    }

    public function render()
    {
        return view('core::livewire.admin.dashboard');
    }
}
