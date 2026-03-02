<?php

namespace Modules\Blog\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Blog\App\Models\Post;

#[Layout('core::layouts.public')]
class BlogPost extends Component
{
    public Post $post;
    public string $locale = 'id';

    public function mount(string $locale, string $slug): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->post = Post::published()
            ->where('slug', $slug)
            ->with(['category', 'author', 'tags'])
            ->firstOrFail();

        // Increment views count
        $this->post->increment('views_count');
    }

    public function getRelatedPostsProperty()
    {
        return Post::published()
            ->where('id', '!=', $this->post->id)
            ->where('blog_category_id', $this->post->blog_category_id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->limit(3)
            ->get();
    }

    public function getReadingTimeProperty(): int
    {
        $content = strip_tags($this->post->getTranslation('content', $this->locale));
        $wordCount = str_word_count($content);
        return max(1, ceil($wordCount / 200));
    }

    public function render()
    {
        return view('blog::livewire.public.blog-post', [
            'relatedPosts' => $this->relatedPosts,
            'readingTime' => $this->readingTime,
        ])->title($this->post->getTranslation('meta_title', $this->locale) ?: $this->post->getTranslation('title', $this->locale));
    }
}
