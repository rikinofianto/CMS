<?php

namespace Modules\Page\App\Livewire\Admin\Pages;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Page\App\Models\Page;
use Modules\Page\App\Models\PageSection;

#[Layout('core::layouts.admin')]
#[Title('Editor Halaman')]
class PageEditor extends Component
{
    public ?int $pageId = null;
    public string $slug = '';
    public string $template = 'default';
    public string $status = 'draft';
    public int $sort_order = 0;
    public bool $is_system = false;

    // Translatable fields
    public array $title = ['id' => '', 'en' => ''];
    public array $subtitle = ['id' => '', 'en' => ''];
    public array $content = ['id' => '', 'en' => ''];
    public array $meta_title = ['id' => '', 'en' => ''];
    public array $meta_description = ['id' => '', 'en' => ''];

    // Sections
    public array $sections = [];

    public function mount(?int $id = null): void
    {
        if ($id) {
            $page = Page::with('sections')->findOrFail($id);
            $this->pageId = $page->id;
            $this->slug = $page->slug;
            $this->template = $page->template;
            $this->status = $page->status->value;
            $this->sort_order = $page->sort_order;
            $this->is_system = $page->is_system;

            $this->title = ['id' => $page->getTranslation('title', 'id', false) ?? '', 'en' => $page->getTranslation('title', 'en', false) ?? ''];
            $this->subtitle = ['id' => $page->getTranslation('subtitle', 'id', false) ?? '', 'en' => $page->getTranslation('subtitle', 'en', false) ?? ''];
            $this->content = ['id' => $page->getTranslation('content', 'id', false) ?? '', 'en' => $page->getTranslation('content', 'en', false) ?? ''];
            $this->meta_title = ['id' => $page->getTranslation('meta_title', 'id', false) ?? '', 'en' => $page->getTranslation('meta_title', 'en', false) ?? ''];
            $this->meta_description = ['id' => $page->getTranslation('meta_description', 'id', false) ?? '', 'en' => $page->getTranslation('meta_description', 'en', false) ?? ''];

            $this->sections = $page->sections->map(function ($section) {
                return [
                    'id' => $section->id,
                    'type' => $section->type,
                    'title' => ['id' => $section->getTranslation('title', 'id', false) ?? '', 'en' => $section->getTranslation('title', 'en', false) ?? ''],
                    'content' => ['id' => $section->getTranslation('content', 'id', false) ?? '', 'en' => $section->getTranslation('content', 'en', false) ?? ''],
                    'sort_order' => $section->sort_order,
                    'is_active' => $section->is_active,
                ];
            })->toArray();
        }
    }

    public function addSection(): void
    {
        $this->sections[] = [
            'id' => null,
            'type' => 'content',
            'title' => ['id' => '', 'en' => ''],
            'content' => ['id' => '', 'en' => ''],
            'sort_order' => count($this->sections),
            'is_active' => true,
        ];
    }

    public function removeSection(int $index): void
    {
        $section = $this->sections[$index] ?? null;

        if ($section && $section['id']) {
            PageSection::find($section['id'])?->delete();
        }

        unset($this->sections[$index]);
        $this->sections = array_values($this->sections);
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'status' => 'required|in:published,draft,archived',
            'template' => 'required|string|max:50',
        ], [
            'title.id.required' => 'Judul (Indonesia) wajib diisi.',
        ]);

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'content' => $this->content,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'template' => $this->template,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
        ];

        if ($this->slug) {
            $data['slug'] = $this->slug;
        }

        if ($this->status === 'published') {
            $data['published_at'] = now();
        }

        if ($this->pageId) {
            $page = Page::findOrFail($this->pageId);
            $page->update($data);
        } else {
            $page = Page::create($data);
            $this->pageId = $page->id;
        }

        // Save sections
        $existingSectionIds = [];
        foreach ($this->sections as $index => $sectionData) {
            $sectionAttributes = [
                'page_id' => $page->id,
                'type' => $sectionData['type'],
                'title' => $sectionData['title'],
                'content' => $sectionData['content'],
                'sort_order' => $index,
                'is_active' => $sectionData['is_active'],
            ];

            if ($sectionData['id']) {
                $section = PageSection::find($sectionData['id']);
                $section?->update($sectionAttributes);
                $existingSectionIds[] = $sectionData['id'];
            } else {
                $section = PageSection::create($sectionAttributes);
                $existingSectionIds[] = $section->id;
            }
        }

        // Delete removed sections
        $page->sections()->whereNotIn('id', $existingSectionIds)->delete();

        session()->flash('success', $this->pageId ? 'Halaman berhasil diperbarui.' : 'Halaman berhasil dibuat.');
        $this->redirect(route('admin.pages.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.pages.page-editor');
    }
}
