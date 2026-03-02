<?php

namespace Modules\Page\App\Livewire\Admin\Clients;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\ClientLogo;

#[Layout('core::layouts.admin')]
#[Title('Kelola Logo Klien')]
class ClientList extends Component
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

    public function getClientsProperty()
    {
        $query = ClientLogo::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        ClientLogo::findOrFail($id)->delete();
        session()->flash('success', 'Logo klien berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        ClientLogo::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Logo klien berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        ClientLogo::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Logo klien berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.clients.client-list', [
            'clients' => $this->clients,
        ]);
    }
}
