<?php

namespace Modules\Service\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Service\App\Models\ServiceCategory;

#[Layout('core::layouts.admin')]
#[Title('Kelola Kategori Layanan')]
class CategoryList extends Component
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

    public function getCategoriesProperty()
    {
        $query = ServiceCategory::withCount('services');

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        $category = ServiceCategory::findOrFail($id);
        $category->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        $category = ServiceCategory::withTrashed()->findOrFail($id);
        $category->restore();
        session()->flash('success', 'Kategori berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $category = ServiceCategory::withTrashed()->findOrFail($id);
        $category->forceDelete();
        session()->flash('success', 'Kategori berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('service::livewire.admin.categories.category-list', [
            'categories' => $this->categories,
        ]);
    }
}
