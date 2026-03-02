<?php

namespace Modules\Contact\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Contact\App\Models\FormSubmission;

#[Layout('core::layouts.admin')]
#[Title('Detail Pesan')]
class SubmissionDetail extends Component
{
    public FormSubmission $submission;
    public string $notes = '';
    public string $status = '';

    public function mount(int $submissionId): void
    {
        $this->submission = FormSubmission::findOrFail($submissionId);
        $this->notes = $this->submission->notes ?? '';
        $this->status = $this->submission->status;

        // Auto-mark as read when viewed
        if ($this->submission->status === 'new') {
            $this->submission->update(['status' => 'read']);
            $this->status = 'read';
        }
    }

    public function updateStatus(): void
    {
        $this->submission->update([
            'status' => $this->status,
            'replied_at' => $this->status === 'replied' ? now() : $this->submission->replied_at,
        ]);

        $this->submission->refresh();
        session()->flash('success', 'Status berhasil diperbarui.');
    }

    public function saveNotes(): void
    {
        $this->submission->update(['notes' => $this->notes]);
        $this->submission->refresh();
        session()->flash('success', 'Catatan berhasil disimpan.');
    }

    public function markAsReplied(): void
    {
        $this->submission->update([
            'status' => 'replied',
            'replied_at' => now(),
        ]);

        $this->status = 'replied';
        $this->submission->refresh();
        session()->flash('success', 'Pesan ditandai sudah dibalas.');
    }

    public function delete(): void
    {
        $this->submission->delete();
        session()->flash('success', 'Pesan berhasil dihapus.');
        $this->redirect(route('admin.submissions.index'), navigate: true);
    }

    public function render()
    {
        return view('contact::livewire.admin.submissions.submission-detail');
    }
}
