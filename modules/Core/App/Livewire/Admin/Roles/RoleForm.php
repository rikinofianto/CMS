<?php

namespace Modules\Core\App\Livewire\Admin\Roles;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

#[Layout('core::layouts.admin')]
#[Title('Form Role')]
class RoleForm extends Component
{
    public ?int $roleId = null;
    public string $name = '';
    public array $selectedPermissions = [];

    public function mount(?int $id = null): void
    {
        if ($id) {
            $role = Role::with('permissions')->findOrFail($id);
            $this->roleId = $role->id;
            $this->name = $role->name;
            $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        }
    }

    public function togglePermission(string $permission): void
    {
        if (in_array($permission, $this->selectedPermissions)) {
            $this->selectedPermissions = array_values(
                array_diff($this->selectedPermissions, [$permission])
            );
        } else {
            $this->selectedPermissions[] = $permission;
        }
    }

    public function toggleGroup(string $group): void
    {
        $groupPermissions = Permission::where('name', 'like', $group . '.%')
            ->pluck('name')
            ->toArray();

        $allSelected = empty(array_diff($groupPermissions, $this->selectedPermissions));

        if ($allSelected) {
            // Deselect all in this group
            $this->selectedPermissions = array_values(
                array_diff($this->selectedPermissions, $groupPermissions)
            );
        } else {
            // Select all in this group
            $this->selectedPermissions = array_values(
                array_unique(array_merge($this->selectedPermissions, $groupPermissions))
            );
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $this->roleId,
        ]);

        if ($this->roleId) {
            $role = Role::findOrFail($this->roleId);
            $role->update(['name' => $this->name]);
        } else {
            $role = Role::create(['name' => $this->name]);
        }

        $role->syncPermissions($this->selectedPermissions);

        session()->flash('success', $this->roleId ? 'Role berhasil diperbarui.' : 'Role berhasil ditambahkan.');

        $this->redirect(route('admin.roles.index'), navigate: true);
    }

    public function getGroupedPermissionsProperty()
    {
        return Permission::all()->groupBy(function ($permission) {
            // Split by dot and use first part as group name (module prefix)
            $parts = explode('.', $permission->name);
            return $parts[0] ?? 'other';
        });
    }

    public function render()
    {
        return view('core::livewire.admin.roles.role-form', [
            'groupedPermissions' => $this->groupedPermissions,
        ]);
    }
}
