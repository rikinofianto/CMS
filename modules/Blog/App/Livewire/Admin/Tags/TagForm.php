<?php

namespace Modules\Blog\App\Livewire\Admin\Tags;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Blog\App\Models\Tag;

#[Layout('core::layouts.admin')]
#[Title('Form Tag')]
class TagForm extends Component
{
    public ?int $tagId = null;

    public array $name = ['id' => '', 'en' => ''];
    public string $slug = '';

    public function mount(?int $tagId = null): void
    {
        if ($tagId) {
            $tag = Tag::findOrFail($tagId);
            $this->tagId = $tag->id;
            $this->name = ['id' => $tag->getTranslation('name', 'id', false) ?? '', 'en' => $tag->getTranslation('name', 'en', false) ?? ''];
            $this->slug = $tag->slug;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name.id' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tags,slug,' . $this->tagId,
        ], [
            'name.id.required' => 'Nama tag (Indonesia) wajib diisi.',
        ]);

        $data = [
            'name' => $this->name,
        ];

        if ($this->slug) {
            $data['slug'] = $this->slug;
        }

        if ($this->tagId) {
            Tag::findOrFail($this->tagId)->update($data);
        } else {
            Tag::create($data);
        }

        session()->flash('success', $this->tagId ? 'Tag berhasil diperbarui.' : 'Tag berhasil ditambahkan.');
        $this->redirect(route('admin.tags.index'), navigate: true);
    }

    public function render()
    {
        return view('blog::livewire.admin.tags.tag-form');
    }
}
