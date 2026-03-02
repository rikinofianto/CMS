<?php

namespace Modules\Page\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;
use Modules\Page\App\Models\ClientLogo;
use Modules\Page\App\Models\Page;
use Modules\Page\App\Models\Testimonial;
use Modules\Service\App\Models\Service;

#[Layout('core::layouts.public')]
class HomePage extends Component
{
    public ?Page $page = null;
    public string $locale = 'id';

    public function mount(string $locale = 'id'): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->page = Page::where('slug', 'home')
            ->where('status', 'published')
            ->with('sections')
            ->first();
    }

    public function getFeaturedServicesProperty()
    {
        return Service::published()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();
    }

    public function getTestimonialsProperty()
    {
        return Testimonial::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();
    }

    public function getClientLogosProperty()
    {
        return ClientLogo::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function render()
    {
        return view('page::livewire.public.home', [
            'featuredServices' => $this->featuredServices,
            'testimonials' => $this->testimonials,
            'clientLogos' => $this->clientLogos,
        ])->title($this->page?->getTranslation('meta_title', $this->locale) ?: ($this->page?->getTranslation('title', $this->locale) ?: __('cms.home')));
    }
}
