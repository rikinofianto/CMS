<?php

namespace Modules\Service\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Service\App\Models\CaseStudy;

#[Layout('core::layouts.admin')]
#[Title('Kelola Studi Kasus')]
class CaseStudyList extends Component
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

    public function getCaseStudiesProperty()
    {
        $query = CaseStudy::with('service');

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('client_name', 'like', '%' . $this->search . '%')
                    ->orWhere('slug', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        $caseStudy = CaseStudy::findOrFail($id);
        $caseStudy->delete();
        session()->flash('success', 'Studi kasus berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        $caseStudy = CaseStudy::withTrashed()->findOrFail($id);
        $caseStudy->restore();
        session()->flash('success', 'Studi kasus berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $caseStudy = CaseStudy::withTrashed()->findOrFail($id);
        $caseStudy->forceDelete();
        session()->flash('success', 'Studi kasus berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('service::livewire.admin.case-studies.case-study-list', [
            'caseStudies' => $this->caseStudies,
        ]);
    }
}
