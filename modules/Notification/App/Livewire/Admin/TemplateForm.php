<?php

namespace Modules\Notification\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Notification\App\Models\NotificationTemplate;

#[Layout('core::layouts.admin')]
#[Title('Form Template Notifikasi')]
class TemplateForm extends Component
{
    public ?int $templateId = null;
    public string $name = '';
    public string $slug = '';
    public array $subject = ['id' => '', 'en' => ''];
    public array $body = ['id' => '', 'en' => ''];
    public string $type = 'email';
    public string $event = 'new_submission';
    public bool $is_active = true;

    public function mount(?int $templateId = null): void
    {
        if ($templateId) {
            $this->templateId = $templateId;
            $template = NotificationTemplate::findOrFail($templateId);
            $this->name = $template->name;
            $this->slug = $template->slug;
            $this->subject = ['id' => $template->getTranslation('subject', 'id'), 'en' => $template->getTranslation('subject', 'en')];
            $this->body = ['id' => $template->getTranslation('body', 'id'), 'en' => $template->getTranslation('body', 'en')];
            $this->type = $template->type;
            $this->event = $template->event;
            $this->is_active = $template->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'subject.id' => 'required|string',
            'body.id' => 'required|string',
            'type' => 'required|in:email,database',
            'event' => 'required|string',
        ]);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'subject' => $this->subject,
            'body' => $this->body,
            'type' => $this->type,
            'event' => $this->event,
            'is_active' => $this->is_active,
        ];

        if ($this->templateId) {
            NotificationTemplate::findOrFail($this->templateId)->update($data);
            session()->flash('success', 'Template berhasil diperbarui.');
        } else {
            NotificationTemplate::create($data);
            session()->flash('success', 'Template berhasil dibuat.');
        }

        $this->redirect(route('admin.notification-templates.index'));
    }

    public function render()
    {
        return view('notification::livewire.admin.template-form');
    }
}
