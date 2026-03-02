<?php

namespace Modules\Page\App\Livewire\Admin\Team;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Page\App\Models\TeamMember;

#[Layout('core::layouts.admin')]
#[Title('Form Anggota Tim')]
class TeamForm extends Component
{
    use WithFileUploads;

    public ?int $memberId = null;

    public array $name = ['id' => '', 'en' => ''];
    public array $position = ['id' => '', 'en' => ''];
    public array $bio = ['id' => '', 'en' => ''];
    public string $email = '';
    public string $phone = '';
    public int $sort_order = 0;
    public bool $is_active = true;
    public $photo;
    public ?string $existingPhoto = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $member = TeamMember::findOrFail($id);
            $this->memberId = $member->id;
            $this->name = ['id' => $member->getTranslation('name', 'id', false) ?? '', 'en' => $member->getTranslation('name', 'en', false) ?? ''];
            $this->position = ['id' => $member->getTranslation('position', 'id', false) ?? '', 'en' => $member->getTranslation('position', 'en', false) ?? ''];
            $this->bio = ['id' => $member->getTranslation('bio', 'id', false) ?? '', 'en' => $member->getTranslation('bio', 'en', false) ?? ''];
            $this->email = $member->email ?? '';
            $this->phone = $member->phone ?? '';
            $this->sort_order = $member->sort_order;
            $this->is_active = $member->is_active;
            $this->existingPhoto = $member->getFirstMediaUrl('photo') ?: null;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name.id' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:2048',
        ], [
            'name.id.required' => 'Nama (Indonesia) wajib diisi.',
        ]);

        $data = [
            'name' => $this->name,
            'position' => $this->position,
            'bio' => $this->bio,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->memberId) {
            $member = TeamMember::findOrFail($this->memberId);
            $member->update($data);
        } else {
            $member = TeamMember::create($data);
        }

        if ($this->photo) {
            $member->clearMediaCollection('photo');
            $member->addMedia($this->photo->getRealPath())
                ->usingFileName($this->photo->getClientOriginalName())
                ->toMediaCollection('photo');
        }

        session()->flash('success', $this->memberId ? 'Anggota tim berhasil diperbarui.' : 'Anggota tim berhasil ditambahkan.');
        $this->redirect(route('admin.team.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.team.team-form');
    }
}
