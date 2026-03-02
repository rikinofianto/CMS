<?php

use Illuminate\Support\Facades\Route;
use Modules\ActivityLog\App\Livewire\Admin\ActivityBrowser;
use Modules\ActivityLog\App\Livewire\Admin\ActivityDetail;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/activity-log', ActivityBrowser::class)->name('admin.activity-log.index');
    Route::get('/activity-log/{activityId}', ActivityDetail::class)->name('admin.activity-log.show');
});
