<?php

namespace Modules\Portfolio\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Portfolio\App\Models\Portfolio;
use Modules\Portfolio\App\Models\PortfolioCategory;

#[Layout('core::layouts.public')]
class PortfolioIndex extends Component
{
    use WithPagination;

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
        $this->resetPage();
    }

    public function getCategoriesProperty()
    {
        return PortfolioCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function render()
    {
        $query = Portfolio::published()->orderBy('sort_order');

        if ($this->category) {
            $cat = PortfolioCategory::where('slug', $this->category)->first();
            if ($cat) {
                $query->where('portfolio_category_id', $cat->id);
            }
        }

        $portfolios = $query->paginate(12);

        return view('portfolio::livewire.public.portfolio-index', [
            'categories' => $this->categories,
            'portfolios' => $portfolios,
        ])->title(__('cms.our_portfolio'));
    }
}
