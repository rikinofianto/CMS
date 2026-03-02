<?php

namespace Modules\Notification\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Notification\App\Models\NotificationTemplate;

#[Layout('core::layouts.admin')]
#[Title('Template Notifikasi')]
class TemplateList extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public bool $showTrashed = false;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingShowTrashed(): void { $this->resetPage(); }

    public function getTemplatesProperty()
    {
        $query = NotificationTemplate::query();
        if ($this->showTrashed) $query->onlyTrashed();
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }
        return $query->latest()->paginate(10);
    }

    public function delete(int $id): void
    {
        NotificationTemplate::findOrFail($id)->delete();
        session()->flash('success', 'Template berhasil dihapus.');
    }

    public function restore(int $id): void
    {
        NotificationTemplate::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Template berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        NotificationTemplate::withTrashed()->findOrFail($id)->forceDelete();
        session()->flash('success', 'Template berhasil dihapus permanen.');
    }

    public function render()
    {
        return view('notification::livewire.admin.template-list', [
            'templates' => $this->templates,
        ]);
    }
}
