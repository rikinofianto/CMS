<?php

namespace Modules\Marketing\App\Livewire\Admin\Leads;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Models\User;
use Modules\Marketing\App\Models\Lead;

#[Layout('core::layouts.admin')]
#[Title('Form Lead')]
class LeadForm extends Component
{
    public ?int $leadId = null;
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $company = '';
    public string $source = 'manual';
    public string $leadStatus = 'new';
    public ?int $assigned_to = null;
    public string $notes = '';

    public function mount(?int $leadId = null): void
    {
        if ($leadId) {
            $this->leadId = $leadId;
            $lead = Lead::findOrFail($leadId);
            $this->name = $lead->name;
            $this->email = $lead->email ?? '';
            $this->phone = $lead->phone ?? '';
            $this->company = $lead->company ?? '';
            $this->source = $lead->source;
            $this->leadStatus = $lead->status;
            $this->assigned_to = $lead->assigned_to;
            $this->notes = $lead->notes ?? '';
        }
    }

    public function getUsersProperty()
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone ?: null,
            'company' => $this->company ?: null,
            'source' => $this->source,
            'status' => $this->leadStatus,
            'assigned_to' => $this->assigned_to,
            'notes' => $this->notes ?: null,
        ];

        if ($this->leadId) {
            Lead::findOrFail($this->leadId)->update($data);
            session()->flash('success', 'Lead berhasil diperbarui.');
        } else {
            Lead::create($data);
            session()->flash('success', 'Lead berhasil dibuat.');
        }

        $this->redirect(route('admin.leads.index'));
    }

    public function render()
    {
        return view('marketing::livewire.admin.leads.lead-form', [
            'users' => $this->users,
        ]);
    }
}
