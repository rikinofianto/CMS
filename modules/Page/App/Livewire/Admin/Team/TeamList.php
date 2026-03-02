<?php

namespace Modules\Page\App\Livewire\Admin\Team;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\TeamMember;

#[Layout('core::layouts.admin')]
#[Title('Kelola Tim')]
class TeamList extends Component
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

    public function getMembersProperty()
    {
        $query = TeamMember::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name->id', 'like', '%' . $this->search . '%')
                    ->orWhere('name->en', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        TeamMember::findOrFail($id)->delete();
        session()->flash('success', 'Anggota tim berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        TeamMember::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Anggota tim berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        TeamMember::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Anggota tim berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.team.team-list', [
            'members' => $this->members,
        ]);
    }
}
