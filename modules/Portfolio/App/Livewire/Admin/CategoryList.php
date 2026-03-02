<?php

namespace Modules\Portfolio\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Portfolio\App\Models\PortfolioCategory;

#[Layout('core::layouts.admin')]
#[Title('Kelola Kategori Portfolio')]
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
        $query = PortfolioCategory::withCount('portfolios');

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name->id', 'like', '%' . $this->search . '%')
                    ->orWhere('name->en', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        PortfolioCategory::findOrFail($id)->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        PortfolioCategory::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Kategori berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        PortfolioCategory::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Kategori berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('portfolio::livewire.admin.categories.category-list', [
            'categories' => $this->categories,
        ]);
    }
}
