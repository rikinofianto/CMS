<?php

namespace Modules\Portfolio\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Portfolio\App\Models\Portfolio;

#[Layout('core::layouts.public')]
class PortfolioDetail extends Component
{
    public Portfolio $portfolio;
    public string $locale = 'id';
    public int $selectedImage = 0;

    public function mount(string $locale, string $slug): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->portfolio = Portfolio::published()
            ->where('slug', $slug)
            ->with('category')
            ->firstOrFail();
    }

    public function selectImage(int $index): void
    {
        $this->selectedImage = $index;
    }

    public function getRelatedPortfoliosProperty()
    {
        return Portfolio::published()
            ->where('id', '!=', $this->portfolio->id)
            ->where('portfolio_category_id', $this->portfolio->portfolio_category_id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
    }

    public function getGalleryImagesProperty(): array
    {
        $images = [];

        if ($this->portfolio->getFirstMediaUrl('featured')) {
            $images[] = $this->portfolio->getFirstMediaUrl('featured');
        }

        foreach ($this->portfolio->getMedia('gallery') as $media) {
            $images[] = $media->getUrl();
        }

        return $images;
    }

    public function render()
    {
        return view('portfolio::livewire.public.portfolio-detail', [
            'relatedPortfolios' => $this->relatedPortfolios,
            'galleryImages' => $this->galleryImages,
        ])->title($this->portfolio->getTranslation('meta_title', $this->locale) ?: $this->portfolio->getTranslation('title', $this->locale));
    }
}
