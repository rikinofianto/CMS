<?php

namespace Modules\Core\App\Livewire\Admin\Settings;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Services\SettingsService;

#[Layout('core::layouts.admin')]
#[Title('Media Sosial')]
class SocialSettings extends Component
{
    public string $facebook = '';
    public string $instagram = '';
    public string $twitter = '';
    public string $linkedin = '';
    public string $youtube = '';
    public string $tiktok = '';

    public function mount(SettingsService $settings): void
    {
        $this->facebook = $settings->get('social.facebook', '') ?? '';
        $this->instagram = $settings->get('social.instagram', '') ?? '';
        $this->twitter = $settings->get('social.twitter', '') ?? '';
        $this->linkedin = $settings->get('social.linkedin', '') ?? '';
        $this->youtube = $settings->get('social.youtube', '') ?? '';
        $this->tiktok = $settings->get('social.tiktok', '') ?? '';
    }

    public function save(SettingsService $settings): void
    {
        $this->validate([
            'facebook' => 'nullable|url|max:500',
            'instagram' => 'nullable|url|max:500',
            'twitter' => 'nullable|url|max:500',
            'linkedin' => 'nullable|url|max:500',
            'youtube' => 'nullable|url|max:500',
            'tiktok' => 'nullable|url|max:500',
        ]);

        $settings->setMany([
            'social.facebook' => $this->facebook,
            'social.instagram' => $this->instagram,
            'social.twitter' => $this->twitter,
            'social.linkedin' => $this->linkedin,
            'social.youtube' => $this->youtube,
            'social.tiktok' => $this->tiktok,
        ], 'social');

        session()->flash('success', 'Pengaturan media sosial berhasil disimpan.');
    }

    public function render()
    {
        return view('core::livewire.admin.settings.social-settings');
    }
}
