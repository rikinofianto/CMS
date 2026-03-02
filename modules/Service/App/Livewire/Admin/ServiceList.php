<?php

namespace Modules\Service\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Service\App\Models\Service;

#[Layout('core::layouts.admin')]
#[Title('Kelola Layanan')]
class ServiceList extends Component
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

    public function getServicesProperty()
    {
        $query = Service::with('category');

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        $service = Service::findOrFail($id);
        $service->delete();
        session()->flash('success', 'Layanan berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        $service = Service::withTrashed()->findOrFail($id);
        $service->restore();
        session()->flash('success', 'Layanan berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $service = Service::withTrashed()->findOrFail($id);
        $service->forceDelete();
        session()->flash('success', 'Layanan berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('service::livewire.admin.services.service-list', [
            'services' => $this->services,
        ]);
    }
}
