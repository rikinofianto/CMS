<?php

namespace Modules\Core\App\Livewire\Admin\Users;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Models\User;
use Spatie\Permission\Models\Role;

#[Layout('core::layouts.admin')]
#[Title('Form Pengguna')]
class UserForm extends Component
{
    public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = '';
    public bool $is_active = true;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $user = User::with('roles')->findOrFail($id);
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->roles->first()?->name ?? '';
            $this->is_active = $user->is_active;
        }
    }

    public function save(): void
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->userId,
            'role' => 'required|string|exists:roles,name',
            'is_active' => 'boolean',
        ];

        if ($this->userId) {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        } else {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $this->validate($rules);

        if ($this->userId) {
            $user = User::findOrFail($this->userId);

            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'is_active' => $this->is_active,
            ];

            if (!empty($this->password)) {
                $data['password'] = $this->password;
            }

            $user->update($data);
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'is_active' => $this->is_active,
            ]);
        }

        $user->syncRoles([$this->role]);

        session()->flash('success', $this->userId ? 'Pengguna berhasil diperbarui.' : 'Pengguna berhasil ditambahkan.');

        $this->redirect(route('admin.users.index'), navigate: true);
    }

    public function getRolesProperty()
    {
        return Role::orderBy('name')->get();
    }

    public function render()
    {
        return view('core::livewire.admin.users.user-form', [
            'roles' => $this->roles,
        ]);
    }
}
