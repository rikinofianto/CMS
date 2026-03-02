<?php

namespace Modules\Service\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Service\App\Models\Service;
use Modules\Service\App\Models\ServiceCategory;

#[Layout('core::layouts.public')]
class ServiceIndex extends Component
{
    public string $locale = 'id';

    #[Url]
    public ?string $category = null;

    public function mount(string $locale = 'id'): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);
    }

    public function filterCategory(?string $slug): void
    {
        $this->category = $slug;
    }

    public function getCategoriesProperty()
    {
        return ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getServicesProperty()
    {
        $query = Service::published()->orderBy('sort_order');

        if ($this->category) {
            $cat = ServiceCategory::where('slug', $this->category)->first();
            if ($cat) {
                $query->where('service_category_id', $cat->id);
            }
        }

        return $query->get();
    }

    public function render()
    {
        return view('service::livewire.public.service-index', [
            'categories' => $this->categories,
            'services' => $this->services,
        ])->title(__('cms.services'));
    }
}
