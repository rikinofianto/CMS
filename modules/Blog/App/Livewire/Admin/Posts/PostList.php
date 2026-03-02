<?php

namespace Modules\Blog\App\Livewire\Admin\Posts;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Blog\App\Models\Category;
use Modules\Blog\App\Models\Post;

#[Layout('core::layouts.admin')]
#[Title('Kelola Artikel')]
class PostList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $categoryId = '';

    public bool $showTrashed = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
    }

    public function getPostsProperty()
    {
        $query = Post::with(['category', 'author', 'tags']);

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title->id', 'like', '%' . $this->search . '%')
                    ->orWhere('title->en', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->categoryId) {
            $query->where('blog_category_id', $this->categoryId);
        }

        return $query->latest()->paginate(10);
    }

    public function getCategoriesProperty()
    {
        return Category::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function delete(int $id): void
    {
        Post::findOrFail($id)->delete();
        session()->flash('success', 'Artikel berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Post::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Artikel berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $post = Post::withTrashed()->findOrFail($id);
        $post->clearMediaCollection('featured');
        $post->tags()->detach();
        $post->forceDelete();
        session()->flash('success', 'Artikel berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('blog::livewire.admin.posts.post-list', [
            'posts' => $this->posts,
            'categories' => $this->categories,
        ]);
    }
}
