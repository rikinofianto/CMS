<?php

namespace Modules\Page\App\Livewire\Admin\Faq;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\Faq;

#[Layout('core::layouts.admin')]
#[Title('Kelola FAQ')]
class FaqList extends Component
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

    public function getFaqsProperty()
    {
        $query = Faq::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('question->id', 'like', '%' . $this->search . '%')
                    ->orWhere('question->en', 'like', '%' . $this->search . '%')
                    ->orWhere('category', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        Faq::findOrFail($id)->delete();
        session()->flash('success', 'FAQ berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Faq::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'FAQ berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Faq::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'FAQ berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.faq.faq-list', [
            'faqs' => $this->faqs,
        ]);
    }
}
