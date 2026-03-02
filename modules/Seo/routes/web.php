<?php

use Illuminate\Support\Facades\Route;
use Modules\Seo\App\Livewire\Admin\RedirectList;
use Modules\Seo\App\Livewire\Admin\RedirectForm;
use Modules\Seo\App\Livewire\Admin\SitemapManager;
use Modules\Seo\App\Livewire\Admin\RobotsEditor;
use Modules\Seo\App\Livewire\Admin\SchemaSettings;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/redirects', RedirectList::class)->name('admin.redirects.index');
    Route::get('/redirects/create', RedirectForm::class)->name('admin.redirects.create');
    Route::get('/redirects/{redirectId}/edit', RedirectForm::class)->name('admin.redirects.edit');

    Route::get('/sitemap', SitemapManager::class)->name('admin.sitemap');
    Route::get('/robots', RobotsEditor::class)->name('admin.robots');
    Route::get('/schema', SchemaSettings::class)->name('admin.schema');
});
