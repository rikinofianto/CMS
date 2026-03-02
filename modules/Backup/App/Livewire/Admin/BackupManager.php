<?php

namespace Modules\Backup\App\Livewire\Admin;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('core::layouts.admin')]
#[Title('Kelola Backup')]
class BackupManager extends Component
{
    public string $output = '';

    public function getBackupsProperty(): array
    {
        $disk = Storage::disk(config('backup.backup.destination.disks.0', 'local'));
        $prefix = config('backup.backup.name', 'laravel-backup');
        $files = [];

        try {
            foreach ($disk->files($prefix) as $file) {
                if (str_ends_with($file, '.zip')) {
                    $files[] = [
                        'path' => $file,
                        'name' => basename($file),
                        'size' => $disk->size($file),
                        'date' => $disk->lastModified($file),
                    ];
                }
            }
        } catch (\Exception $e) {
            // Backup directory may not exist yet
        }

        usort($files, fn($a, $b) => $b['date'] <=> $a['date']);
        return $files;
    }

    public function createBackup(): void
    {
        try {
            Artisan::call('backup:run', ['--only-db' => true]);
            $this->output = Artisan::output();
            session()->flash('success', 'Backup berhasil dibuat.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    public function deleteBackup(string $path): void
    {
        try {
            $disk = Storage::disk(config('backup.backup.destination.disks.0', 'local'));
            $disk->delete($path);
            session()->flash('success', 'Backup berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus backup: ' . $e->getMessage());
        }
    }

    public function downloadBackup(string $path)
    {
        $disk = Storage::disk(config('backup.backup.destination.disks.0', 'local'));
        return response()->download($disk->path($path));
    }

    public function render()
    {
        return view('backup::livewire.admin.backup-manager', [
            'backups' => $this->backups,
        ]);
    }
}
