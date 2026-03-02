<?php

use Illuminate\Support\Facades\Route;
use Modules\Page\App\Livewire\Admin\Pages\PageList;
use Modules\Page\App\Livewire\Admin\Pages\PageEditor;
use Modules\Page\App\Livewire\Admin\Team\TeamList;
use Modules\Page\App\Livewire\Admin\Team\TeamForm;
use Modules\Page\App\Livewire\Admin\Testimonials\TestimonialList;
use Modules\Page\App\Livewire\Admin\Testimonials\TestimonialForm;
use Modules\Page\App\Livewire\Admin\Clients\ClientList;
use Modules\Page\App\Livewire\Admin\Clients\ClientForm;
use Modules\Page\App\Livewire\Admin\Values\ValueList;
use Modules\Page\App\Livewire\Admin\Values\ValueForm;
use Modules\Page\App\Livewire\Admin\Timeline\TimelineList;
use Modules\Page\App\Livewire\Admin\Timeline\TimelineForm;
use Modules\Page\App\Livewire\Admin\Faq\FaqList;
use Modules\Page\App\Livewire\Admin\Faq\FaqForm;
// Admin Routes
Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    // Pages
    Route::get('/pages', PageList::class)->name('admin.pages.index');
    Route::get('/pages/create', PageEditor::class)->name('admin.pages.create');
    Route::get('/pages/{id}/edit', PageEditor::class)->name('admin.pages.edit');

    // Team Members
    Route::get('/team', TeamList::class)->name('admin.team.index');
    Route::get('/team/create', TeamForm::class)->name('admin.team.create');
    Route::get('/team/{id}/edit', TeamForm::class)->name('admin.team.edit');

    // Testimonials
    Route::get('/testimonials', TestimonialList::class)->name('admin.testimonials.index');
    Route::get('/testimonials/create', TestimonialForm::class)->name('admin.testimonials.create');
    Route::get('/testimonials/{id}/edit', TestimonialForm::class)->name('admin.testimonials.edit');

    // Client Logos
    Route::get('/clients', ClientList::class)->name('admin.clients.index');
    Route::get('/clients/create', ClientForm::class)->name('admin.clients.create');
    Route::get('/clients/{id}/edit', ClientForm::class)->name('admin.clients.edit');

    // Company Values
    Route::get('/values', ValueList::class)->name('admin.values.index');
    Route::get('/values/create', ValueForm::class)->name('admin.values.create');
    Route::get('/values/{id}/edit', ValueForm::class)->name('admin.values.edit');

    // Timeline Events
    Route::get('/timeline', TimelineList::class)->name('admin.timeline.index');
    Route::get('/timeline/create', TimelineForm::class)->name('admin.timeline.create');
    Route::get('/timeline/{id}/edit', TimelineForm::class)->name('admin.timeline.edit');

    // FAQ
    Route::get('/faq', FaqList::class)->name('admin.faq.index');
    Route::get('/faq/create', FaqForm::class)->name('admin.faq.create');
    Route::get('/faq/{id}/edit', FaqForm::class)->name('admin.faq.edit');
});

// Public Routes
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(['web', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/', \Modules\Page\App\Livewire\Public\HomePage::class)->name('public.home');
    Route::get('/about', \Modules\Page\App\Livewire\Public\AboutPage::class)->name('public.about');
});
