<?php

namespace Modules\Seo\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;

#[Layout('core::layouts.admin')]
#[Title('Robots.txt')]
class RobotsEditor extends Component
{
    public string $content = '';

    public function mount(): void
    {
        $settings = app(SettingsService::class);
        $this->content = $settings->get('seo.robots_txt', "User-agent: *\nAllow: /\nSitemap: " . url('sitemap.xml'));
    }

    public function save(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('seo.robots_txt', $this->content);
        session()->flash('success', 'Robots.txt berhasil disimpan.');
    }

    public function render()
    {
        return view('seo::livewire.admin.robots-editor');
    }
}
