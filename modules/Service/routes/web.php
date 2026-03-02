<?php

use Illuminate\Support\Facades\Route;
use Modules\Service\App\Livewire\Admin\ServiceList;
use Modules\Service\App\Livewire\Admin\ServiceForm;
use Modules\Service\App\Livewire\Admin\CategoryList;
use Modules\Service\App\Livewire\Admin\CategoryForm;
use Modules\Service\App\Livewire\Admin\CaseStudyList;
use Modules\Service\App\Livewire\Admin\CaseStudyForm;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    // Services
    Route::get('/services', ServiceList::class)->name('admin.services.index');
    Route::get('/services/create', ServiceForm::class)->name('admin.services.create');
    Route::get('/services/{serviceId}/edit', ServiceForm::class)->name('admin.services.edit');

    // Service Categories
    Route::get('/service-categories', CategoryList::class)->name('admin.service-categories.index');
    Route::get('/service-categories/create', CategoryForm::class)->name('admin.service-categories.create');
    Route::get('/service-categories/{categoryId}/edit', CategoryForm::class)->name('admin.service-categories.edit');

    // Case Studies
    Route::get('/case-studies', CaseStudyList::class)->name('admin.case-studies.index');
    Route::get('/case-studies/create', CaseStudyForm::class)->name('admin.case-studies.create');
    Route::get('/case-studies/{caseStudyId}/edit', CaseStudyForm::class)->name('admin.case-studies.edit');
});

// Public Routes
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(['web', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/services', \Modules\Service\App\Livewire\Public\ServiceIndex::class)->name('public.services');
    Route::get('/services/{slug}', \Modules\Service\App\Livewire\Public\ServiceDetail::class)->name('public.service.detail');
});
