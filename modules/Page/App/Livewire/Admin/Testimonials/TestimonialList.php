<?php

namespace Modules\Page\App\Livewire\Admin\Testimonials;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\Testimonial;

#[Layout('core::layouts.admin')]
#[Title('Kelola Testimoni')]
class TestimonialList extends Component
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

    public function getTestimonialsProperty()
    {
        $query = Testimonial::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('author_name', 'like', '%' . $this->search . '%')
                    ->orWhere('company', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        Testimonial::findOrFail($id)->delete();
        session()->flash('success', 'Testimoni berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        Testimonial::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Testimoni berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        Testimonial::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Testimoni berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.testimonials.testimonial-list', [
            'testimonials' => $this->testimonials,
        ]);
    }
}
