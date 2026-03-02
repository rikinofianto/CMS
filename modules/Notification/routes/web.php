<?php

use Illuminate\Support\Facades\Route;
use Modules\Notification\App\Livewire\Admin\NotificationCenter;
use Modules\Notification\App\Livewire\Admin\TemplateList;
use Modules\Notification\App\Livewire\Admin\TemplateForm;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/notifications', NotificationCenter::class)->name('admin.notifications.center');
    Route::get('/notification-templates', TemplateList::class)->name('admin.notification-templates.index');
    Route::get('/notification-templates/create', TemplateForm::class)->name('admin.notification-templates.create');
    Route::get('/notification-templates/{templateId}/edit', TemplateForm::class)->name('admin.notification-templates.edit');
});
