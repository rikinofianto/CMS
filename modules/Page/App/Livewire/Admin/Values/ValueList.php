<?php

namespace Modules\Page\App\Livewire\Admin\Values;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\CompanyValue;

#[Layout('core::layouts.admin')]
#[Title('Kelola Nilai Perusahaan')]
class ValueList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showTrashed = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
    }

    public function getValuesProperty()
    {
        $query = CompanyValue::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title->id', 'like', '%' . $this->search . '%')
                    ->orWhere('title->en', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        CompanyValue::findOrFail($id)->delete();
        session()->flash('success', 'Nilai perusahaan berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        CompanyValue::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Nilai perusahaan berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        CompanyValue::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Nilai perusahaan berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.values.value-list', [
            'values' => $this->values,
        ]);
    }
}
