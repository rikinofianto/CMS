<?php

namespace Modules\Blog\App\Livewire\Admin\Tags;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Blog\App\Models\Tag;

#[Layout('core::layouts.admin')]
#[Title('Kelola Tag')]
class TagList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function getTagsProperty()
    {
        $query = Tag::withCount('posts');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name->id', 'like', '%' . $this->search . '%')
                    ->orWhere('name->en', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        return $query->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        Tag::findOrFail($id)->delete();
        session()->flash('success', 'Tag berhasil dihapus.');
    }

    public function render()
    {
        return view('blog::livewire.admin.tags.tag-list', [
            'tags' => $this->tags,
        ]);
    }
}
