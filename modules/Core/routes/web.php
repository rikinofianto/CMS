<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\App\Livewire\Admin\Dashboard;
use Modules\Core\App\Livewire\Admin\Settings\GeneralSettings;
use Modules\Core\App\Livewire\Admin\Settings\ContactSettings;
use Modules\Core\App\Livewire\Admin\Settings\SocialSettings;
use Modules\Core\App\Livewire\Admin\Users\UserList;
use Modules\Core\App\Livewire\Admin\Users\UserForm;
use Modules\Core\App\Livewire\Admin\Roles\RoleList;
use Modules\Core\App\Livewire\Admin\Roles\RoleForm;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', Dashboard::class)->name('admin.dashboard');

    // Settings
    Route::get('/settings/general', GeneralSettings::class)->name('admin.settings.general');
    Route::get('/settings/contact', ContactSettings::class)->name('admin.settings.contact');
    Route::get('/settings/social', SocialSettings::class)->name('admin.settings.social');

    // Users
    Route::get('/users', UserList::class)->name('admin.users.index');
    Route::get('/users/create', UserForm::class)->name('admin.users.create');
    Route::get('/users/{userId}/edit', UserForm::class)->name('admin.users.edit');

    // Roles
    Route::get('/roles', RoleList::class)->name('admin.roles.index');
    Route::get('/roles/create', RoleForm::class)->name('admin.roles.create');
    Route::get('/roles/{roleId}/edit', RoleForm::class)->name('admin.roles.edit');

    // Profile
    Route::get('/profile', \Modules\Auth\App\Livewire\Profile::class)->name('admin.profile');
});

// Locale redirect
Route::get('/', function () {
    return redirect('/' . (session('locale', config('app.locale', 'id'))));
});
