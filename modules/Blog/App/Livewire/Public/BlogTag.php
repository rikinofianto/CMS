<?php

namespace Modules\Blog\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Blog\App\Models\Category;
use Modules\Blog\App\Models\Post;
use Modules\Blog\App\Models\Tag;

#[Layout('core::layouts.public')]
class BlogTag extends Component
{
    use WithPagination;

    public Tag $tag;
    public string $locale = 'id';

    public function mount(string $locale, string $slug): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->tag = Tag::where('slug', $slug)->firstOrFail();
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

    public function render()
    {
        $posts = Post::published()
            ->whereHas('tags', function ($q) {
                $q->where('tags.id', $this->tag->id);
            })
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(9);

        return view('blog::livewire.public.blog-tag', [
            'posts' => $posts,
            'categories' => $this->categories,
            'popularTags' => $this->popularTags,
        ])->title($this->tag->getTranslation('name', $this->locale) . ' - ' . __('cms.blog'));
    }
}
