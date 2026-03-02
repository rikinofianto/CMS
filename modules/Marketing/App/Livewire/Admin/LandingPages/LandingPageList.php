<?php

namespace Modules\Marketing\App\Livewire\Admin\LandingPages;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Marketing\App\Models\LandingPage;

#[Layout('core::layouts.admin')]
#[Title('Landing Pages')]
class LandingPageList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingShowTrashed(): void { $this->resetPage(); }

    public function getPagesProperty()
    {
        $query = LandingPage::query();
        if ($this->showTrashed) $query->onlyTrashed();
        if ($this->search) {
            $query->where('title->id', 'like', '%' . $this->search . '%')
                ->orWhere('title->en', 'like', '%' . $this->search . '%');
        }
        return $query->latest()->paginate(10);
    }

    public function toggleActive(int $id): void
    {
        $page = LandingPage::findOrFail($id);
        $page->update(['is_active' => !$page->is_active]);
    }

    public function delete(int $id): void
    {
        LandingPage::findOrFail($id)->delete();
        session()->flash('success', 'Landing page berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        LandingPage::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Landing page berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        LandingPage::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Landing page berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('marketing::livewire.admin.landing-pages.landing-page-list', [
            'pages' => $this->pages,
        ]);
    }
}
