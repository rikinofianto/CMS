<?php

use Illuminate\Support\Facades\Route;
use Modules\Backup\App\Livewire\Admin\BackupManager;
use Modules\Backup\App\Livewire\Admin\MaintenanceMode;
use Modules\Backup\App\Livewire\Admin\ArtisanRunner;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/backup', BackupManager::class)->name('admin.backup.index');
    Route::get('/maintenance', MaintenanceMode::class)->name('admin.maintenance');
    Route::get('/artisan', ArtisanRunner::class)->name('admin.artisan');
});
