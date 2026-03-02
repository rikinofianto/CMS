<?php

namespace Modules\Page\App\Livewire\Admin\Timeline;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Page\App\Models\TimelineEvent;

#[Layout('core::layouts.admin')]
#[Title('Form Timeline')]
class TimelineForm extends Component
{
    public ?int $eventId = null;

    public string $year = '';
    public array $title = ['id' => '', 'en' => ''];
    public array $description = ['id' => '', 'en' => ''];
    public int $sort_order = 0;
    public bool $is_active = true;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $event = TimelineEvent::findOrFail($id);
            $this->eventId = $event->id;
            $this->year = $event->year;
            $this->title = ['id' => $event->getTranslation('title', 'id', false) ?? '', 'en' => $event->getTranslation('title', 'en', false) ?? ''];
            $this->description = ['id' => $event->getTranslation('description', 'id', false) ?? '', 'en' => $event->getTranslation('description', 'en', false) ?? ''];
            $this->sort_order = $event->sort_order;
            $this->is_active = $event->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'year' => 'required|string|max:10',
            'title.id' => 'required|string|max:255',
        ], [
            'year.required' => 'Tahun wajib diisi.',
            'title.id.required' => 'Judul (Indonesia) wajib diisi.',
        ]);

        $data = [
            'year' => $this->year,
            'title' => $this->title,
            'description' => $this->description,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->eventId) {
            TimelineEvent::findOrFail($this->eventId)->update($data);
        } else {
            TimelineEvent::create($data);
        }

        session()->flash('success', $this->eventId ? 'Event timeline berhasil diperbarui.' : 'Event timeline berhasil ditambahkan.');
        $this->redirect(route('admin.timeline.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.timeline.timeline-form');
    }
}
