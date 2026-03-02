<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\App\Livewire\Admin\Posts\PostList;
use Modules\Blog\App\Livewire\Admin\Posts\PostForm;
use Modules\Blog\App\Livewire\Admin\Categories\CategoryList;
use Modules\Blog\App\Livewire\Admin\Categories\CategoryForm;
use Modules\Blog\App\Livewire\Admin\Tags\TagList;
use Modules\Blog\App\Livewire\Admin\Tags\TagForm;

Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    // Posts
    Route::get('/posts', PostList::class)->name('admin.posts.index');
    Route::get('/posts/create', PostForm::class)->name('admin.posts.create');
    Route::get('/posts/{postId}/edit', PostForm::class)->name('admin.posts.edit');

    // Blog Categories
    Route::get('/blog-categories', CategoryList::class)->name('admin.blog-categories.index');
    Route::get('/blog-categories/create', CategoryForm::class)->name('admin.blog-categories.create');
    Route::get('/blog-categories/{categoryId}/edit', CategoryForm::class)->name('admin.blog-categories.edit');

    // Tags
    Route::get('/tags', TagList::class)->name('admin.tags.index');
    Route::get('/tags/create', TagForm::class)->name('admin.tags.create');
    Route::get('/tags/{tagId}/edit', TagForm::class)->name('admin.tags.edit');
});

// Public Routes
Route::prefix('{locale}')->where(['locale' => 'id|en'])->middleware(['web', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/blog', \Modules\Blog\App\Livewire\Public\BlogIndex::class)->name('public.blog');
    Route::get('/blog/{slug}', \Modules\Blog\App\Livewire\Public\BlogPost::class)->name('public.blog.post');
    Route::get('/blog/category/{slug}', \Modules\Blog\App\Livewire\Public\BlogCategory::class)->name('public.blog.category');
    Route::get('/blog/tag/{slug}', \Modules\Blog\App\Livewire\Public\BlogTag::class)->name('public.blog.tag');
});
