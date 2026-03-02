<?php

namespace Modules\Core\App\Livewire\Admin\Roles;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('core::layouts.admin')]
#[Title('Role & Izin')]
class RoleList extends Component
{
    public function delete(int $id): void
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'Super Admin') {
            session()->flash('error', 'Role Super Admin tidak dapat dihapus.');
            return;
        }

        $role->delete();
        session()->flash('success', 'Role berhasil dihapus.');
    }

    public function render()
    {
        $roles = Role::withCount(['permissions', 'users'])->orderBy('name')->get();

        return view('core::livewire.admin.roles.role-list', [
            'roles' => $roles,
        ]);
    }
}
