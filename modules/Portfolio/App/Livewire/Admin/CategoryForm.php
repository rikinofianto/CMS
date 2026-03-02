<?php

namespace Modules\Portfolio\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Portfolio\App\Models\PortfolioCategory;

#[Layout('core::layouts.admin')]
#[Title('Form Kategori Portfolio')]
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
            $category = PortfolioCategory::findOrFail($categoryId);
            $this->categoryId = $category->id;
            $this->name = [
                'id' => $category->getTranslation('name', 'id', false) ?? '',
                'en' => $category->getTranslation('name', 'en', false) ?? '',
            ];
            $this->description = [
                'id' => $category->getTranslation('description', 'id', false) ?? '',
                'en' => $category->getTranslation('description', 'en', false) ?? '',
            ];
            $this->slug = $category->slug;
            $this->sort_order = $category->sort_order;
            $this->is_active = $category->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name.id' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:portfolio_categories,slug,' . $this->categoryId,
        ], [
            'name.id.required' => 'Nama kategori (Indonesia) wajib diisi.',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug ?: null,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->categoryId) {
            PortfolioCategory::findOrFail($this->categoryId)->update($data);
        } else {
            PortfolioCategory::create($data);
        }

        session()->flash('success', $this->categoryId ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
        $this->redirect(route('admin.portfolio-categories.index'), navigate: true);
    }

    public function render()
    {
        return view('portfolio::livewire.admin.categories.category-form');
    }
}
