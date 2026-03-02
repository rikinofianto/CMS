<?php

use Illuminate\Support\Facades\Route;
use Modules\Media\App\Livewire\Admin\MediaManager;

Route::prefix('admin/media')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', MediaManager::class)->name('admin.media.index');
});
