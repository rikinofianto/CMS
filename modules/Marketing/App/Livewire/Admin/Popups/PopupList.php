<?php

namespace Modules\Marketing\App\Livewire\Admin\Popups;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Marketing\App\Models\Popup;

#[Layout('core::layouts.admin')]
#[Title('Kelola Popup')]
class PopupList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingShowTrashed(): void { $this->resetPage(); }

    public function getPopupsProperty()
    {
        $query = Popup::query();
        if ($this->showTrashed) $query->onlyTrashed();
        if ($this->search) {
            $query->where('title->id', 'like', '%' . $this->search . '%')
                ->orWhere('title->en', 'like', '%' . $this->search . '%');
        }
        return $query->latest()->paginate(10);
    }

    public function toggleActive(int $id): void
    {
        $popup = Popup::findOrFail($id);
        $popup->update(['is_active' => !$popup->is_active]);
    }

    public function delete(int $id): void
    {
        Popup::findOrFail($id)->delete();
        session()->flash('success', 'Popup berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Popup::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Popup berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Popup::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Popup berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('marketing::livewire.admin.popups.popup-list', [
            'popups' => $this->popups,
        ]);
    }
}
