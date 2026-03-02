<?php

namespace Modules\Page\App\Livewire\Admin\Clients;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Page\App\Models\ClientLogo;

#[Layout('core::layouts.admin')]
#[Title('Form Logo Klien')]
class ClientForm extends Component
{
    use WithFileUploads;

    public ?int $clientId = null;

    public string $name = '';
    public string $url = '';
    public int $sort_order = 0;
    public bool $is_active = true;
    public $logo;
    public ?string $existingLogo = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $client = ClientLogo::findOrFail($id);
            $this->clientId = $client->id;
            $this->name = $client->name;
            $this->url = $client->url ?? '';
            $this->sort_order = $client->sort_order;
            $this->is_active = $client->is_active;
            $this->existingLogo = $client->getFirstMediaUrl('logo') ?: null;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|url|max:255',
            'logo' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Nama klien wajib diisi.',
        ]);

        $data = [
            'name' => $this->name,
            'url' => $this->url ?: null,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->clientId) {
            $client = ClientLogo::findOrFail($this->clientId);
            $client->update($data);
        } else {
            $client = ClientLogo::create($data);
        }

        if ($this->logo) {
            $client->clearMediaCollection('logo');
            $client->addMedia($this->logo->getRealPath())
                ->usingFileName($this->logo->getClientOriginalName())
                ->toMediaCollection('logo');
        }

        session()->flash('success', $this->clientId ? 'Logo klien berhasil diperbarui.' : 'Logo klien berhasil ditambahkan.');
        $this->redirect(route('admin.clients.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.clients.client-form');
    }
}
