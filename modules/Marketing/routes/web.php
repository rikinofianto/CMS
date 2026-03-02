<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketing\App\Livewire\Admin\Popups\PopupList;
use Modules\Marketing\App\Livewire\Admin\Popups\PopupForm;
use Modules\Marketing\App\Livewire\Admin\Banners\BannerList;
use Modules\Marketing\App\Livewire\Admin\Banners\BannerForm;
use Modules\Marketing\App\Livewire\Admin\Leads\LeadList;
use Modules\Marketing\App\Livewire\Admin\Leads\LeadForm;
use Modules\Marketing\App\Livewire\Admin\LandingPages\LandingPageList;
use Modules\Marketing\App\Livewire\Admin\LandingPages\LandingPageForm;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    // Popups
    Route::get('/popups', PopupList::class)->name('admin.popups.index');
    Route::get('/popups/create', PopupForm::class)->name('admin.popups.create');
    Route::get('/popups/{popupId}/edit', PopupForm::class)->name('admin.popups.edit');

    // Banners
    Route::get('/banners', BannerList::class)->name('admin.banners.index');
    Route::get('/banners/create', BannerForm::class)->name('admin.banners.create');
    Route::get('/banners/{bannerId}/edit', BannerForm::class)->name('admin.banners.edit');

    // Leads
    Route::get('/leads', LeadList::class)->name('admin.leads.index');
    Route::get('/leads/create', LeadForm::class)->name('admin.leads.create');
    Route::get('/leads/{leadId}/edit', LeadForm::class)->name('admin.leads.edit');

    // Landing Pages
    Route::get('/landing-pages', LandingPageList::class)->name('admin.landing-pages.index');
    Route::get('/landing-pages/create', LandingPageForm::class)->name('admin.landing-pages.create');
    Route::get('/landing-pages/{pageId}/edit', LandingPageForm::class)->name('admin.landing-pages.edit');
});

// Public - Landing Page
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(['web', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/lp/{slug}', \Modules\Marketing\App\Livewire\Public\LandingPageView::class)->name('public.landing-page');
});
