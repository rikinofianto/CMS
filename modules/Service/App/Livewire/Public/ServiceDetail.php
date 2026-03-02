<?php

namespace Modules\Service\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Service\App\Models\Service;

#[Layout('core::layouts.public')]
class ServiceDetail extends Component
{
    public Service $service;
    public string $locale = 'id';

    public function mount(string $locale, string $slug): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->service = Service::published()
            ->where('slug', $slug)
            ->with(['category', 'benefits', 'caseStudies' => function ($q) {
                $q->where('is_active', true);
            }])
            ->firstOrFail();
    }

    public function getRelatedServicesProperty()
    {
        return Service::published()
            ->where('id', '!=', $this->service->id)
            ->where('service_category_id', $this->service->service_category_id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
    }

    public function render()
    {
        return view('service::livewire.public.service-detail', [
            'relatedServices' => $this->relatedServices,
        ])->title($this->service->getTranslation('meta_title', $this->locale) ?: $this->service->getTranslation('title', $this->locale));
    }
}
