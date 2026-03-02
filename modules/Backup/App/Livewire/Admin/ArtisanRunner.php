<?php

namespace Modules\Backup\App\Livewire\Admin;

use Illuminate\Support\Facades\Artisan;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('core::layouts.admin')]
#[Title('Artisan Runner')]
class ArtisanRunner extends Component
{
    public string $output = '';
    public string $lastCommand = '';

    protected array $allowedCommands = [
        'cache:clear' => 'Hapus Cache Aplikasi',
        'config:clear' => 'Hapus Config Cache',
        'view:clear' => 'Hapus View Cache',
        'route:clear' => 'Hapus Route Cache',
        'optimize' => 'Optimasi Aplikasi',
        'optimize:clear' => 'Hapus Semua Cache',
        'migrate' => 'Jalankan Migrasi',
        'storage:link' => 'Buat Storage Link',
        'queue:restart' => 'Restart Queue Worker',
    ];

    public function runCommand(string $command): void
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            session()->flash('error', 'Hanya Super Admin yang dapat menjalankan perintah artisan.');
            return;
        }

        if (!array_key_exists($command, $this->allowedCommands)) {
            session()->flash('error', 'Perintah tidak diizinkan.');
            return;
        }

        try {
            $params = $command === 'migrate' ? ['--force' => true] : [];
            Artisan::call($command, $params);
            $this->output = Artisan::output();
            $this->lastCommand = $command;

            activity()
                ->causedBy(auth()->user())
                ->withProperties(['command' => $command, 'output' => $this->output])
                ->log("Menjalankan artisan: {$command}");

            session()->flash('success', "Perintah '{$command}' berhasil dijalankan.");
        } catch (\Exception $e) {
            $this->output = $e->getMessage();
            session()->flash('error', 'Gagal menjalankan perintah: ' . $e->getMessage());
        }
    }

    public function getCommandsProperty(): array
    {
        return $this->allowedCommands;
    }

    public function render()
    {
        return view('backup::livewire.admin.artisan-runner', [
            'commands' => $this->commands,
        ]);
    }
}
