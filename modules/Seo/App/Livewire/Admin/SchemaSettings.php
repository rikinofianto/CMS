<?php

namespace Modules\Seo\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;

#[Layout('core::layouts.admin')]
#[Title('Schema Markup')]
class SchemaSettings extends Component
{
    public string $org_name = '';
    public string $org_url = '';
    public string $org_logo = '';
    public string $org_phone = '';
    public string $org_email = '';
    public string $org_address = '';

    public function mount(): void
    {
        $settings = app(SettingsService::class);
        $this->org_name = $settings->get('schema.org_name', $settings->getSiteName());
        $this->org_url = $settings->get('schema.org_url', config('app.url'));
        $this->org_logo = $settings->get('schema.org_logo', '');
        $this->org_phone = $settings->get('schema.org_phone', $settings->get('contact.phone', ''));
        $this->org_email = $settings->get('schema.org_email', $settings->get('contact.email', ''));
        $this->org_address = $settings->get('schema.org_address', $settings->get('contact.address', ''));
    }

    public function save(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('schema.org_name', $this->org_name);
        $settings->set('schema.org_url', $this->org_url);
        $settings->set('schema.org_logo', $this->org_logo);
        $settings->set('schema.org_phone', $this->org_phone);
        $settings->set('schema.org_email', $this->org_email);
        $settings->set('schema.org_address', $this->org_address);
        session()->flash('success', 'Schema markup berhasil disimpan.');
    }

    public function render()
    {
        return view('seo::livewire.admin.schema-settings');
    }
}
