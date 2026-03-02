<?php

namespace Modules\Core\App\Livewire\Admin\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;

#[Layout('core::layouts.admin')]
#[Title('Pengaturan Umum')]
class GeneralSettings extends Component
{
    public string $siteName = '';
    public string $tagline = '';
    public string $footerText = '';
    public bool $maintenanceMode = false;
    public string $maintenanceMessage = '';

    public function mount(SettingsService $settings): void
    {
        $this->siteName = $settings->get('general.site_name', '') ?? '';
        $this->tagline = $settings->get('general.tagline', '') ?? '';
        $this->footerText = $settings->get('general.footer_text', '') ?? '';
        $this->maintenanceMode = (bool) $settings->get('general.maintenance_mode', false);
        $this->maintenanceMessage = $settings->get('general.maintenance_message', '') ?? '';
    }

    public function save(SettingsService $settings): void
    {
        $this->validate([
            'siteName' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:500',
            'footerText' => 'nullable|string|max:1000',
            'maintenanceMessage' => 'nullable|string|max:1000',
        ]);

        $settings->setMany([
            'general.site_name' => $this->siteName,
            'general.tagline' => $this->tagline,
            'general.footer_text' => $this->footerText,
            'general.maintenance_mode' => $this->maintenanceMode,
            'general.maintenance_message' => $this->maintenanceMessage,
        ], 'general');

        session()->flash('success', 'Pengaturan umum berhasil disimpan.');
    }

    public function render()
    {
        return view('core::livewire.admin.settings.general-settings');
    }
}
