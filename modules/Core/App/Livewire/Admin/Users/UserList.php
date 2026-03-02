<?php

namespace Modules\Core\App\Livewire\Admin\Users;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Core\App\Models\User;

#[Layout('core::layouts.admin')]
#[Title('Kelola Pengguna')]
class UserList extends Component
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

    public function getUsersProperty()
    {
        $query = User::with('roles');

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        return $query->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menghapus akun sendiri.');
            return;
        }

        $user->delete();
        session()->flash('success', 'Pengguna berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        session()->flash('success', 'Pengguna berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();
        session()->flash('success', 'Pengguna berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('core::livewire.admin.users.user-list', [
            'users' => $this->users,
        ]);
    }
}
