<?php

namespace Modules\Portfolio\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Portfolio\App\Models\Portfolio;
use Modules\Portfolio\App\Models\PortfolioCategory;

#[Layout('core::layouts.admin')]
#[Title('Kelola Portfolio')]
class PortfolioList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public string $statusFilter = '';
    public string $categoryFilter = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
    }

    public function getPortfoliosProperty()
    {
        $query = Portfolio::with('category');

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title->id', 'like', '%' . $this->search . '%')
                    ->orWhere('title->en', 'like', '%' . $this->search . '%')
                    ->orWhere('client_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->categoryFilter) {
            $query->where('portfolio_category_id', $this->categoryFilter);
        }

        return $query->orderBy('sort_order')->latest()->paginate(10);
    }

    public function getCategoriesProperty()
    {
        return PortfolioCategory::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function delete(int $id): void
    {
        Portfolio::findOrFail($id)->delete();
        session()->flash('success', 'Portfolio berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Portfolio::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Portfolio berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $portfolio = Portfolio::withTrashed()->findOrFail($id);
        $portfolio->clearMediaCollection('featured');
        $portfolio->clearMediaCollection('gallery');
        $portfolio->forceDelete();
        session()->flash('success', 'Portfolio berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('portfolio::livewire.admin.portfolios.portfolio-list', [
            'portfolios' => $this->portfolios,
            'categories' => $this->categories,
        ]);
    }
}
