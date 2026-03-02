<?php

namespace Modules\Core\App\Livewire\Admin\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;

#[Layout('core::layouts.admin')]
#[Title('Pengaturan Kontak')]
class ContactSettings extends Component
{
    public string $email = '';
    public string $phone = '';
    public string $whatsapp = '';
    public string $address = '';
    public string $googleMapsEmbed = '';

    public function mount(SettingsService $settings): void
    {
        $this->email = $settings->get('contact.email', '') ?? '';
        $this->phone = $settings->get('contact.phone', '') ?? '';
        $this->whatsapp = $settings->get('contact.whatsapp', '') ?? '';
        $this->address = $settings->get('contact.address', '') ?? '';
        $this->googleMapsEmbed = $settings->get('contact.google_maps_embed', '') ?? '';
    }

    public function save(SettingsService $settings): void
    {
        $this->validate([
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'googleMapsEmbed' => 'nullable|string|max:2000',
        ]);

        $settings->setMany([
            'contact.email' => $this->email,
            'contact.phone' => $this->phone,
            'contact.whatsapp' => $this->whatsapp,
            'contact.address' => $this->address,
            'contact.google_maps_embed' => $this->googleMapsEmbed,
        ], 'contact');

        session()->flash('success', 'Pengaturan kontak berhasil disimpan.');
    }

    public function render()
    {
        return view('core::livewire.admin.settings.contact-settings');
    }
}
