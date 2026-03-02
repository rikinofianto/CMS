<?php

namespace Modules\Marketing\App\Livewire\Admin\Banners;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Marketing\App\Models\Banner;

#[Layout('core::layouts.admin')]
#[Title('Kelola Banner')]
class BannerList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public string $positionFilter = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingShowTrashed(): void { $this->resetPage(); }

    public function getBannersProperty()
    {
        $query = Banner::query();
        if ($this->showTrashed) $query->onlyTrashed();
        if ($this->search) {
            $query->where('title->id', 'like', '%' . $this->search . '%')
                ->orWhere('title->en', 'like', '%' . $this->search . '%');
        }
        if ($this->positionFilter) {
            $query->where('position', $this->positionFilter);
        }
        return $query->orderBy('sort_order')->latest()->paginate(10);
    }

    public function toggleActive(int $id): void
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => !$banner->is_active]);
    }

    public function delete(int $id): void
    {
        Banner::findOrFail($id)->delete();
        session()->flash('success', 'Banner berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Banner::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Banner berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Banner::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Banner berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('marketing::livewire.admin.banners.banner-list', [
            'banners' => $this->banners,
        ]);
    }
}
