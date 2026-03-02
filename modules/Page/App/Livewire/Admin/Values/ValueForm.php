<?php

namespace Modules\Page\App\Livewire\Admin\Values;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Page\App\Models\CompanyValue;

#[Layout('core::layouts.admin')]
#[Title('Form Nilai Perusahaan')]
class ValueForm extends Component
{
    public ?int $valueId = null;

    public array $title = ['id' => '', 'en' => ''];
    public array $description = ['id' => '', 'en' => ''];
    public string $icon = '';
    public int $sort_order = 0;
    public bool $is_active = true;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $value = CompanyValue::findOrFail($id);
            $this->valueId = $value->id;
            $this->title = ['id' => $value->getTranslation('title', 'id', false) ?? '', 'en' => $value->getTranslation('title', 'en', false) ?? ''];
            $this->description = ['id' => $value->getTranslation('description', 'id', false) ?? '', 'en' => $value->getTranslation('description', 'en', false) ?? ''];
            $this->icon = $value->icon ?? '';
            $this->sort_order = $value->sort_order;
            $this->is_active = $value->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
        ], [
            'title.id.required' => 'Judul (Indonesia) wajib diisi.',
        ]);

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon ?: null,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->valueId) {
            CompanyValue::findOrFail($this->valueId)->update($data);
        } else {
            CompanyValue::create($data);
        }

        session()->flash('success', $this->valueId ? 'Nilai perusahaan berhasil diperbarui.' : 'Nilai perusahaan berhasil ditambahkan.');
        $this->redirect(route('admin.values.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.values.value-form');
    }
}
