<?php

namespace Modules\Page\App\Livewire\Admin\Timeline;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Page\App\Models\TimelineEvent;

#[Layout('core::layouts.admin')]
#[Title('Kelola Timeline')]
class TimelineList extends Component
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

    public function getEventsProperty()
    {
        $query = TimelineEvent::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('year', 'like', '%' . $this->search . '%')
                    ->orWhere('title->id', 'like', '%' . $this->search . '%')
                    ->orWhere('title->en', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('sort_order')->paginate(10);
    }

    public function delete(int $id): void
    {
        TimelineEvent::findOrFail($id)->delete();
        session()->flash('success', 'Event timeline berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        TimelineEvent::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Event timeline berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        TimelineEvent::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Event timeline berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('page::livewire.admin.timeline.timeline-list', [
            'events' => $this->events,
        ]);
    }
}
