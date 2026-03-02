<?php

namespace Modules\Backup\App\Livewire\Admin;

use Illuminate\Support\Facades\Artisan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;

#[Layout('core::layouts.admin')]
#[Title('Mode Maintenance')]
class MaintenanceMode extends Component
{
    public bool $isDown = false;
    public string $secret = '';
    public string $message = '';

    public function mount(): void
    {
        $this->isDown = app()->isDownForMaintenance();
        $settings = app(SettingsService::class);
        $this->secret = $settings->get('maintenance.secret', '');
        $this->message = $settings->get('maintenance.message', 'Situs sedang dalam perbaikan. Silakan kembali nanti.');
    }

    public function toggleMaintenance(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('maintenance.secret', $this->secret);
        $settings->set('maintenance.message', $this->message);

        if ($this->isDown) {
            Artisan::call('up');
            $this->isDown = false;
            session()->flash('success', 'Mode maintenance dinonaktifkan.');
        } else {
            $params = [];
            if ($this->secret) {
                $params['--secret'] = $this->secret;
            }
            Artisan::call('down', $params);
            $this->isDown = true;
            session()->flash('success', 'Mode maintenance diaktifkan.' . ($this->secret ? ' Akses bypass: ' . url($this->secret) : ''));
        }
    }

    public function saveSettings(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('maintenance.secret', $this->secret);
        $settings->set('maintenance.message', $this->message);
        session()->flash('success', 'Pengaturan maintenance berhasil disimpan.');
    }

    public function render()
    {
        return view('backup::livewire.admin.maintenance-mode');
    }
}
