<?php

namespace Modules\Blog\App\Livewire\Admin\Categories;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Blog\App\Models\Category;

#[Layout('core::layouts.admin')]
#[Title('Form Kategori Blog')]
class CategoryForm extends Component
{
    public ?int $categoryId = null;

    public array $name = ['id' => '', 'en' => ''];
    public array $description = ['id' => '', 'en' => ''];
    public string $slug = '';
    public int $sort_order = 0;
    public bool $is_active = true;

    public function mount(?int $categoryId = null): void
    {
        if ($categoryId) {
            $category = Category::findOrFail($categoryId);
            $this->categoryId = $category->id;
            $this->name = ['id' => $category->getTranslation('name', 'id', false) ?? '', 'en' => $category->getTranslation('name', 'en', false) ?? ''];
            $this->description = ['id' => $category->getTranslation('description', 'id', false) ?? '', 'en' => $category->getTranslation('description', 'en', false) ?? ''];
            $this->slug = $category->slug;
            $this->sort_order = $category->sort_order;
            $this->is_active = $category->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name.id' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_categories,slug,' . $this->categoryId,
            'sort_order' => 'integer',
        ], [
            'name.id.required' => 'Nama kategori (Indonesia) wajib diisi.',
        ]);

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->slug) {
            $data['slug'] = $this->slug;
        }

        if ($this->categoryId) {
            Category::findOrFail($this->categoryId)->update($data);
        } else {
            Category::create($data);
        }

        session()->flash('success', $this->categoryId ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
        $this->redirect(route('admin.blog-categories.index'), navigate: true);
    }

    public function render()
    {
        return view('blog::livewire.admin.categories.category-form');
    }
}
