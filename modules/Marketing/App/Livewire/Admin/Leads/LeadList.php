<?php

namespace Modules\Marketing\App\Livewire\Admin\Leads;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Core\App\Models\User;
use Modules\Marketing\App\Models\Lead;

#[Layout('core::layouts.admin')]
#[Title('Kelola Leads')]
class LeadList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public string $statusFilter = '';
    public string $sourceFilter = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingShowTrashed(): void { $this->resetPage(); }

    public function getLeadsProperty()
    {
        $query = Lead::with('assignedUser');
        if ($this->showTrashed) $query->onlyTrashed();
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('company', 'like', '%' . $this->search . '%');
            });
        }
        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }
        if ($this->sourceFilter) {
            $query->where('source', $this->sourceFilter);
        }
        return $query->latest()->paginate(15);
    }

    public function getUsersProperty()
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    public function updateStatus(int $id, string $newStatus): void
    {
        Lead::findOrFail($id)->update(['status' => $newStatus]);
    }

    public function delete(int $id): void
    {
        Lead::findOrFail($id)->delete();
        session()->flash('success', 'Lead berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Lead::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Lead berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Lead::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Lead berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('marketing::livewire.admin.leads.lead-list', [
            'leads' => $this->leads,
            'users' => $this->users,
        ]);
    }
}
