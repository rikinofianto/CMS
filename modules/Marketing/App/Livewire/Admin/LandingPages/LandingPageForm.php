<?php

namespace Modules\Marketing\App\Livewire\Admin\LandingPages;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Marketing\App\Models\LandingPage;

#[Layout('core::layouts.admin')]
#[Title('Form Landing Page')]
class LandingPageForm extends Component
{
    public ?int $pageId = null;
    public array $title = ['id' => '', 'en' => ''];
    public array $description = ['id' => '', 'en' => ''];
    public string $slug = '';
    public array $blocks = [];
    public bool $is_active = true;
    public ?string $published_at = null;

    protected array $blockTypes = [
        'hero' => 'Hero Section',
        'features' => 'Fitur',
        'testimonials' => 'Testimoni',
        'pricing' => 'Harga',
        'cta' => 'Call to Action',
        'faq' => 'FAQ',
        'gallery' => 'Galeri',
        'contact_form' => 'Form Kontak',
        'text' => 'Teks Bebas',
    ];

    public function mount(?int $pageId = null): void
    {
        if ($pageId) {
            $this->pageId = $pageId;
            $page = LandingPage::findOrFail($pageId);
            $this->title = ['id' => $page->getTranslation('title', 'id'), 'en' => $page->getTranslation('title', 'en')];
            $this->description = ['id' => $page->getTranslation('description', 'id') ?? '', 'en' => $page->getTranslation('description', 'en') ?? ''];
            $this->slug = $page->slug;
            $this->blocks = $page->blocks ?? [];
            $this->is_active = $page->is_active;
            $this->published_at = $page->published_at?->format('Y-m-d\TH:i');
        }
    }

    public function getBlockTypesProperty(): array
    {
        return $this->blockTypes;
    }

    public function addBlock(string $type): void
    {
        $this->blocks[] = [
            'type' => $type,
            'title' => $this->blockTypes[$type] ?? $type,
            'content' => ['id' => '', 'en' => ''],
            'settings' => [],
        ];
    }

    public function removeBlock(int $index): void
    {
        unset($this->blocks[$index]);
        $this->blocks = array_values($this->blocks);
    }

    public function moveBlockUp(int $index): void
    {
        if ($index > 0) {
            [$this->blocks[$index - 1], $this->blocks[$index]] = [$this->blocks[$index], $this->blocks[$index - 1]];
        }
    }

    public function moveBlockDown(int $index): void
    {
        if ($index < count($this->blocks) - 1) {
            [$this->blocks[$index], $this->blocks[$index + 1]] = [$this->blocks[$index + 1], $this->blocks[$index]];
        }
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'blocks' => $this->blocks,
            'is_active' => $this->is_active,
            'published_at' => $this->published_at ?: null,
        ];

        if ($this->pageId) {
            LandingPage::findOrFail($this->pageId)->update($data);
            session()->flash('success', 'Landing page berhasil diperbarui.');
        } else {
            LandingPage::create($data);
            session()->flash('success', 'Landing page berhasil dibuat.');
        }

        $this->redirect(route('admin.landing-pages.index'));
    }

    public function render()
    {
        return view('marketing::livewire.admin.landing-pages.landing-page-form', [
            'blockTypeOptions' => $this->blockTypes,
        ]);
    }
}
