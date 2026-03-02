<?php

use Illuminate\Support\Facades\Route;
use Modules\Portfolio\App\Livewire\Admin\CategoryForm;
use Modules\Portfolio\App\Livewire\Admin\CategoryList;
use Modules\Portfolio\App\Livewire\Admin\PortfolioForm;
use Modules\Portfolio\App\Livewire\Admin\PortfolioList;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/portfolio', PortfolioList::class)->name('admin.portfolio.index');
    Route::get('/portfolio/create', PortfolioForm::class)->name('admin.portfolio.create');
    Route::get('/portfolio/{portfolioId}/edit', PortfolioForm::class)->name('admin.portfolio.edit');

    Route::get('/portfolio-categories', CategoryList::class)->name('admin.portfolio-categories.index');
    Route::get('/portfolio-categories/create', CategoryForm::class)->name('admin.portfolio-categories.create');
    Route::get('/portfolio-categories/{categoryId}/edit', CategoryForm::class)->name('admin.portfolio-categories.edit');
});

// Public Routes
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(['web', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/portfolio', \Modules\Portfolio\App\Livewire\Public\PortfolioIndex::class)->name('public.portfolio');
    Route::get('/portfolio/{slug}', \Modules\Portfolio\App\Livewire\Public\PortfolioDetail::class)->name('public.portfolio.detail');
});
