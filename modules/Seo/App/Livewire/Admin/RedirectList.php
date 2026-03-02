<?php

namespace Modules\Seo\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Seo\App\Models\Redirect;

#[Layout('core::layouts.admin')]
#[Title('Kelola Redirect')]
class RedirectList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingShowTrashed(): void { $this->resetPage(); }

    public function getRedirectsProperty()
    {
        $query = Redirect::query();
        if ($this->showTrashed) $query->onlyTrashed();
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('source_url', 'like', '%' . $this->search . '%')
                    ->orWhere('target_url', 'like', '%' . $this->search . '%');
            });
        }
        return $query->latest()->paginate(15);
    }

    public function delete(int $id): void
    {
        Redirect::findOrFail($id)->delete();
        session()->flash('success', 'Redirect berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Redirect::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Redirect berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Redirect::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Redirect berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('seo::livewire.admin.redirect-list', [
            'redirects' => $this->redirects,
        ]);
    }
}
