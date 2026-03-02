<?php

namespace Modules\Portfolio\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Portfolio\App\Models\Portfolio;
use Modules\Portfolio\App\Models\PortfolioCategory;

#[Layout('core::layouts.admin')]
#[Title('Form Portfolio')]
class PortfolioForm extends Component
{
    use WithFileUploads;

    public ?int $portfolioId = null;

    public array $title = ['id' => '', 'en' => ''];
    public array $excerpt = ['id' => '', 'en' => ''];
    public array $content = ['id' => '', 'en' => ''];
    public array $meta_title = ['id' => '', 'en' => ''];
    public array $meta_description = ['id' => '', 'en' => ''];

    public ?int $portfolio_category_id = null;
    public string $slug = '';
    public string $client_name = '';
    public string $project_url = '';
    public ?string $completion_date = null;
    public string $status = 'draft';
    public bool $is_featured = false;
    public int $sort_order = 0;

    public $featured_image = null;
    public $gallery_images = [];
    public ?string $existing_featured_url = null;
    public array $existing_gallery = [];

    public function mount(?int $portfolioId = null): void
    {
        if ($portfolioId) {
            $portfolio = Portfolio::findOrFail($portfolioId);
            $this->portfolioId = $portfolio->id;

            $this->title = [
                'id' => $portfolio->getTranslation('title', 'id', false) ?? '',
                'en' => $portfolio->getTranslation('title', 'en', false) ?? '',
            ];
            $this->excerpt = [
                'id' => $portfolio->getTranslation('excerpt', 'id', false) ?? '',
                'en' => $portfolio->getTranslation('excerpt', 'en', false) ?? '',
            ];
            $this->content = [
                'id' => $portfolio->getTranslation('content', 'id', false) ?? '',
                'en' => $portfolio->getTranslation('content', 'en', false) ?? '',
            ];
            $this->meta_title = [
                'id' => $portfolio->getTranslation('meta_title', 'id', false) ?? '',
                'en' => $portfolio->getTranslation('meta_title', 'en', false) ?? '',
            ];
            $this->meta_description = [
                'id' => $portfolio->getTranslation('meta_description', 'id', false) ?? '',
                'en' => $portfolio->getTranslation('meta_description', 'en', false) ?? '',
            ];

            $this->portfolio_category_id = $portfolio->portfolio_category_id;
            $this->slug = $portfolio->slug;
            $this->client_name = $portfolio->client_name ?? '';
            $this->project_url = $portfolio->project_url ?? '';
            $this->completion_date = $portfolio->completion_date?->format('Y-m-d');
            $this->status = $portfolio->status->value;
            $this->is_featured = $portfolio->is_featured;
            $this->sort_order = $portfolio->sort_order;

            // Load existing media
            $featuredMedia = $portfolio->getFirstMedia('featured');
            if ($featuredMedia) {
                $this->existing_featured_url = $featuredMedia->getUrl();
            }

            $this->existing_gallery = $portfolio->getMedia('gallery')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'name' => $media->file_name,
                ];
            })->toArray();
        }
    }

    public function removeExistingFeatured(): void
    {
        if ($this->portfolioId) {
            $portfolio = Portfolio::findOrFail($this->portfolioId);
            $portfolio->clearMediaCollection('featured');
            $this->existing_featured_url = null;
        }
    }

    public function removeExistingGalleryImage(int $mediaId): void
    {
        if ($this->portfolioId) {
            $portfolio = Portfolio::findOrFail($this->portfolioId);
            $media = $portfolio->getMedia('gallery')->firstWhere('id', $mediaId);
            if ($media) {
                $media->delete();
            }
            $this->existing_gallery = collect($this->existing_gallery)
                ->reject(fn($item) => $item['id'] === $mediaId)
                ->values()
                ->toArray();
        }
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'portfolio_category_id' => 'nullable|exists:portfolio_categories,id',
            'slug' => 'nullable|string|max:255|unique:portfolios,slug,' . $this->portfolioId,
            'client_name' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
            'completion_date' => 'nullable|date',
            'status' => 'required|in:draft,published,archived',
            'sort_order' => 'integer|min:0',
            'featured_image' => 'nullable|image|max:2048',
            'gallery_images.*' => 'nullable|image|max:2048',
        ], [
            'title.id.required' => 'Judul (Indonesia) wajib diisi.',
            'featured_image.image' => 'File harus berupa gambar.',
            'featured_image.max' => 'Ukuran gambar maksimal 2MB.',
            'gallery_images.*.image' => 'Semua file galeri harus berupa gambar.',
            'gallery_images.*.max' => 'Ukuran gambar galeri maksimal 2MB.',
        ]);

        $data = [
            'portfolio_category_id' => $this->portfolio_category_id,
            'title' => $this->title,
            'slug' => $this->slug ?: null,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'client_name' => $this->client_name ?: null,
            'project_url' => $this->project_url ?: null,
            'completion_date' => $this->completion_date ?: null,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
        ];

        if ($this->status === 'published' && !$this->portfolioId) {
            $data['published_at'] = now();
        }

        if ($this->portfolioId) {
            $portfolio = Portfolio::findOrFail($this->portfolioId);
            $portfolio->update($data);
        } else {
            $portfolio = Portfolio::create($data);
        }

        // Handle featured image upload
        if ($this->featured_image) {
            $portfolio->clearMediaCollection('featured');
            $portfolio->addMedia($this->featured_image->getRealPath())
                ->usingFileName($this->featured_image->getClientOriginalName())
                ->toMediaCollection('featured');
        }

        // Handle gallery images upload
        if (!empty($this->gallery_images)) {
            foreach ($this->gallery_images as $image) {
                $portfolio->addMedia($image->getRealPath())
                    ->usingFileName($image->getClientOriginalName())
                    ->toMediaCollection('gallery');
            }
        }

        session()->flash('success', $this->portfolioId ? 'Portfolio berhasil diperbarui.' : 'Portfolio berhasil ditambahkan.');
        $this->redirect(route('admin.portfolio.index'), navigate: true);
    }

    public function getCategoriesProperty()
    {
        return PortfolioCategory::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function render()
    {
        return view('portfolio::livewire.admin.portfolios.portfolio-form', [
            'categories' => $this->categories,
        ]);
    }
}
