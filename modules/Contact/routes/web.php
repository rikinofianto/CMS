<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\App\Livewire\Admin\SubmissionList;
use Modules\Contact\App\Livewire\Admin\SubmissionDetail;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    Route::get('/submissions', SubmissionList::class)->name('admin.submissions.index');
    Route::get('/submissions/{submissionId}', SubmissionDetail::class)->name('admin.submissions.show');
});

// Public Routes
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(['web', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/contact', \Modules\Contact\App\Livewire\Public\ContactPage::class)->name('public.contact');
});
