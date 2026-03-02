<?php

namespace Modules\Blog\App\Livewire\Admin\Posts;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Blog\App\Models\Category;
use Modules\Blog\App\Models\Post;
use Modules\Blog\App\Models\Tag;

#[Layout('core::layouts.admin')]
#[Title('Form Artikel')]
class PostForm extends Component
{
    use WithFileUploads;

    public ?int $postId = null;

    // Translatable fields
    public array $title = ['id' => '', 'en' => ''];
    public array $excerpt = ['id' => '', 'en' => ''];
    public array $content = ['id' => '', 'en' => ''];
    public array $meta_title = ['id' => '', 'en' => ''];
    public array $meta_description = ['id' => '', 'en' => ''];

    // Regular fields
    public string $slug = '';
    public ?int $blog_category_id = null;
    public string $status = 'draft';
    public bool $is_featured = false;
    public bool $allow_comments = true;
    public ?string $published_at = null;

    // Tags
    public string $tag_input = '';
    public array $selectedTagIds = [];

    // Featured image
    public $featured_image;
    public ?string $existingFeaturedImage = null;

    public function mount(?int $postId = null): void
    {
        if ($postId) {
            $post = Post::with('tags')->findOrFail($postId);
            $this->postId = $post->id;

            $this->title = ['id' => $post->getTranslation('title', 'id', false) ?? '', 'en' => $post->getTranslation('title', 'en', false) ?? ''];
            $this->excerpt = ['id' => $post->getTranslation('excerpt', 'id', false) ?? '', 'en' => $post->getTranslation('excerpt', 'en', false) ?? ''];
            $this->content = ['id' => $post->getTranslation('content', 'id', false) ?? '', 'en' => $post->getTranslation('content', 'en', false) ?? ''];
            $this->meta_title = ['id' => $post->getTranslation('meta_title', 'id', false) ?? '', 'en' => $post->getTranslation('meta_title', 'en', false) ?? ''];
            $this->meta_description = ['id' => $post->getTranslation('meta_description', 'id', false) ?? '', 'en' => $post->getTranslation('meta_description', 'en', false) ?? ''];

            $this->slug = $post->slug;
            $this->blog_category_id = $post->blog_category_id;
            $this->status = $post->status->value;
            $this->is_featured = $post->is_featured;
            $this->allow_comments = $post->allow_comments;
            $this->published_at = $post->published_at?->format('Y-m-d\TH:i');

            $this->selectedTagIds = $post->tags->pluck('id')->toArray();
            $this->existingFeaturedImage = $post->getFirstMediaUrl('featured') ?: null;
        }
    }

    public function addTagFromInput(): void
    {
        $tagName = trim($this->tag_input);
        if (empty($tagName)) {
            return;
        }

        // Find existing tag or create new one
        $tag = Tag::where('name->id', $tagName)
            ->orWhere('name->en', $tagName)
            ->orWhere('slug', \Illuminate\Support\Str::slug($tagName))
            ->first();

        if (!$tag) {
            $tag = Tag::create([
                'name' => ['id' => $tagName, 'en' => $tagName],
            ]);
        }

        if (!in_array($tag->id, $this->selectedTagIds)) {
            $this->selectedTagIds[] = $tag->id;
        }

        $this->tag_input = '';
    }

    public function removeTag(int $tagId): void
    {
        $this->selectedTagIds = array_values(array_filter($this->selectedTagIds, fn($id) => $id !== $tagId));
    }

    public function removeExistingImage(): void
    {
        $this->existingFeaturedImage = null;
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug,' . $this->postId,
            'status' => 'required|in:published,draft,archived',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'featured_image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ], [
            'title.id.required' => 'Judul artikel (Indonesia) wajib diisi.',
        ]);

        $data = [
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'blog_category_id' => $this->blog_category_id ?: null,
            'status' => $this->status,
            'is_featured' => $this->is_featured,
            'allow_comments' => $this->allow_comments,
            'published_at' => $this->published_at ?: null,
        ];

        if ($this->slug) {
            $data['slug'] = $this->slug;
        }

        if ($this->status === 'published' && empty($this->published_at)) {
            $data['published_at'] = now();
        }

        if ($this->postId) {
            $post = Post::findOrFail($this->postId);
            $post->update($data);
        } else {
            $data['user_id'] = auth()->id();
            $post = Post::create($data);
            $this->postId = $post->id;
        }

        // Sync tags
        $post->tags()->sync($this->selectedTagIds);

        // Handle featured image
        if ($this->featured_image) {
            $post->clearMediaCollection('featured');
            $post->addMedia($this->featured_image->getRealPath())
                ->usingFileName($this->featured_image->getClientOriginalName())
                ->toMediaCollection('featured');
        } elseif ($this->existingFeaturedImage === null && $this->postId) {
            $post->clearMediaCollection('featured');
        }

        session()->flash('success', $this->postId ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil ditambahkan.');
        $this->redirect(route('admin.posts.index'), navigate: true);
    }

    public function getCategoriesProperty()
    {
        return Category::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function getAllTagsProperty()
    {
        return Tag::orderBy('name->id')->get();
    }

    public function getSelectedTagsProperty()
    {
        if (empty($this->selectedTagIds)) {
            return collect();
        }
        return Tag::whereIn('id', $this->selectedTagIds)->get();
    }

    public function render()
    {
        return view('blog::livewire.admin.posts.post-form', [
            'categories' => $this->categories,
            'allTags' => $this->allTags,
            'selectedTags' => $this->selectedTags,
        ]);
    }
}
