<?php

namespace Modules\Blog\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Blog\App\Models\Category;
use Modules\Blog\App\Models\Post;
use Modules\Blog\App\Models\Tag;

#[Layout('core::layouts.public')]
class BlogIndex extends Component
{
    use WithPagination;

    public string $locale = 'id';

    public function mount(string $locale = 'id'): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);
    }

    public function getFeaturedPostProperty()
    {
        return Post::published()
            ->where('is_featured', true)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->first();
    }

    public function getCategoriesProperty()
    {
        return Category::where('is_active', true)
            ->withCount(['posts' => function ($q) {
                $q->published();
            }])
            ->orderBy('sort_order')
            ->get();
    }

    public function getPopularTagsProperty()
    {
        return Tag::withCount(['posts' => function ($q) {
                $q->published();
            }])
            ->orderByDesc('posts_count')
            ->limit(15)
            ->get();
    }

    public function getRecentPostsProperty()
    {
        return Post::published()
            ->with('category')
            ->latest('published_at')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        $posts = Post::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(9);

        return view('blog::livewire.public.blog-index', [
            'featuredPost' => $this->featuredPost,
            'posts' => $posts,
            'categories' => $this->categories,
            'popularTags' => $this->popularTags,
            'recentPosts' => $this->recentPosts,
        ])->title(__('cms.blog'));
    }
}
