<?php

namespace Modules\Contact\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Contact\App\Models\FormSubmission;

#[Layout('core::layouts.admin')]
#[Title('Pesan Masuk')]
class SubmissionList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = 'all';

    public bool $showTrashed = false;

    public array $selected = [];
    public bool $selectAll = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selected = $this->submissions->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        } else {
            $this->selected = [];
        }
    }

    public function getNewCountProperty(): int
    {
        return FormSubmission::new()->count();
    }

    public function getSubmissionsProperty()
    {
        $query = FormSubmission::query();

        if ($this->showTrashed) {
            $query = $query->onlyTrashed();
        }

        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('subject', 'like', '%' . $this->search . '%');
            });
        }

        return $query->latest()->paginate(10);
    }

    public function markAsRead(int $id): void
    {
        $submission = FormSubmission::findOrFail($id);
        $submission->update(['status' => 'read']);
        session()->flash('success', 'Pesan ditandai sudah dibaca.');
    }

    public function bulkMarkAsRead(): void
    {
        if (empty($this->selected)) {
            session()->flash('error', 'Pilih pesan terlebih dahulu.');
            return;
        }

        FormSubmission::whereIn('id', $this->selected)->update(['status' => 'read']);
        $this->selected = [];
        $this->selectAll = false;
        session()->flash('success', 'Pesan yang dipilih ditandai sudah dibaca.');
    }

    public function bulkDelete(): void
    {
        if (empty($this->selected)) {
            session()->flash('error', 'Pilih pesan terlebih dahulu.');
            return;
        }

        FormSubmission::whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->selectAll = false;
        session()->flash('success', 'Pesan yang dipilih berhasil dihapus.');
    }

    public function delete(int $id): void
    {
        $submission = FormSubmission::findOrFail($id);
        $submission->delete();
        session()->flash('success', 'Pesan berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        $submission = FormSubmission::withTrashed()->findOrFail($id);
        $submission->restore();
        session()->flash('success', 'Pesan berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $submission = FormSubmission::withTrashed()->findOrFail($id);
        $submission->forceDelete();
        session()->flash('success', 'Pesan berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('contact::livewire.admin.submissions.submission-list', [
            'submissions' => $this->submissions,
            'newCount' => $this->newCount,
        ]);
    }
}
