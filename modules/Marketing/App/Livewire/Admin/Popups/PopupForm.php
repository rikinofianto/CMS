<?php

namespace Modules\Marketing\App\Livewire\Admin\Popups;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Marketing\App\Models\Popup;

#[Layout('core::layouts.admin')]
#[Title('Form Popup')]
class PopupForm extends Component
{
    public ?int $popupId = null;
    public array $title = ['id' => '', 'en' => ''];
    public array $content = ['id' => '', 'en' => ''];
    public string $trigger_type = 'time';
    public string $trigger_value = '5';
    public string $position = 'center';
    public ?string $start_date = null;
    public ?string $end_date = null;
    public bool $is_active = true;
    public bool $show_once = false;

    public function mount(?int $popupId = null): void
    {
        if ($popupId) {
            $this->popupId = $popupId;
            $popup = Popup::findOrFail($popupId);
            $this->title = ['id' => $popup->getTranslation('title', 'id'), 'en' => $popup->getTranslation('title', 'en')];
            $this->content = ['id' => $popup->getTranslation('content', 'id'), 'en' => $popup->getTranslation('content', 'en')];
            $this->trigger_type = $popup->trigger_type;
            $this->trigger_value = $popup->trigger_value ?? '';
            $this->position = $popup->position;
            $this->start_date = $popup->start_date?->format('Y-m-d\TH:i');
            $this->end_date = $popup->end_date?->format('Y-m-d\TH:i');
            $this->is_active = $popup->is_active;
            $this->show_once = $popup->show_once;
        }
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'content.id' => 'required|string',
            'trigger_type' => 'required|in:time,scroll,exit_intent',
            'position' => 'required|in:center,bottom-right,bottom-left,top',
        ]);

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'trigger_type' => $this->trigger_type,
            'trigger_value' => $this->trigger_value ?: null,
            'position' => $this->position,
            'start_date' => $this->start_date ?: null,
            'end_date' => $this->end_date ?: null,
            'is_active' => $this->is_active,
            'show_once' => $this->show_once,
        ];

        if ($this->popupId) {
            Popup::findOrFail($this->popupId)->update($data);
            session()->flash('success', 'Popup berhasil diperbarui.');
        } else {
            Popup::create($data);
            session()->flash('success', 'Popup berhasil dibuat.');
        }

        $this->redirect(route('admin.popups.index'));
    }

    public function render()
    {
        return view('marketing::livewire.admin.popups.popup-form');
    }
}
