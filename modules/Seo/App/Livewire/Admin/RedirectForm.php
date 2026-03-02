<?php

namespace Modules\Seo\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Seo\App\Models\Redirect;

#[Layout('core::layouts.admin')]
#[Title('Form Redirect')]
class RedirectForm extends Component
{
    public ?int $redirectId = null;
    public string $source_url = '';
    public string $target_url = '';
    public int $status_code = 301;
    public bool $is_active = true;

    public function mount(?int $redirectId = null): void
    {
        if ($redirectId) {
            $this->redirectId = $redirectId;
            $redirect = Redirect::findOrFail($redirectId);
            $this->source_url = $redirect->source_url;
            $this->target_url = $redirect->target_url;
            $this->status_code = $redirect->status_code;
            $this->is_active = $redirect->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'source_url' => 'required|string|max:500',
            'target_url' => 'required|string|max:500',
            'status_code' => 'required|in:301,302',
        ]);

        $data = [
            'source_url' => $this->source_url,
            'target_url' => $this->target_url,
            'status_code' => $this->status_code,
            'is_active' => $this->is_active,
        ];

        if ($this->redirectId) {
            Redirect::findOrFail($this->redirectId)->update($data);
            session()->flash('success', 'Redirect berhasil diperbarui.');
        } else {
            Redirect::create($data);
            session()->flash('success', 'Redirect berhasil dibuat.');
        }

        $this->redirect(route('admin.redirects.index'));
    }

    public function render()
    {
        return view('seo::livewire.admin.redirect-form');
    }
}
