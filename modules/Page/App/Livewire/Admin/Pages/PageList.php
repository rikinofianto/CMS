<?php

namespace Modules\Page\App\Livewire\Admin\Pages;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\Page;

#[Layout('core::layouts.admin')]
#[Title('Kelola Halaman')]
class PageList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showTrashed = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
    }

    public function getPagesProperty()
    {
        $query = Page::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title->id', 'like', '%' . $this->search . '%')
                    ->orWhere('title->en', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        $page = Page::findOrFail($id);

        if ($page->is_system) {
            session()->flash('error', 'Halaman sistem tidak dapat dihapus.');
            return;
        }

        $page->delete();
        session()->flash('success', 'Halaman berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Page::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Halaman berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Page::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Halaman berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.pages.page-list', [
            'pages' => $this->pages,
        ]);
    }
}
