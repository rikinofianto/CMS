<?php

namespace Modules\Marketing\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Marketing\App\Models\LandingPage;

#[Layout('core::layouts.public')]
class LandingPageView extends Component
{
    public LandingPage $page;

    public function mount(string $slug): void
    {
        $this->page = LandingPage::where('slug', $slug)->active()->firstOrFail();
    }

    public function render()
    {
        return view('marketing::livewire.public.landing-page-view')
            ->title($this->page->getTranslation('title', app()->getLocale()));
    }
}
