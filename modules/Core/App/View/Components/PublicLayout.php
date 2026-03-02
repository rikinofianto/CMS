<?php

namespace Modules\Core\App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;
use Modules\Core\App\Services\SettingsService;

class PublicLayout extends Component
{
    public string $siteName;
    public ?string $logo;
    public ?string $favicon;
    public ?string $whatsapp;
    public array $socialLinks;
    public string $metaTitle;
    public string $metaDescription;
    public ?string $gaId;

    public function __construct(
        public string $title = '',
    ) {
        $settings = app(SettingsService::class);

        $this->siteName = $settings->getSiteName();
        $this->logo = $settings->getLogo();
        $this->favicon = $settings->getFavicon();
        $this->whatsapp = $settings->getWhatsAppNumber();
        $this->socialLinks = $settings->getSocialLinks();
        $this->metaTitle = $this->title ?: $this->siteName;
        $this->metaDescription = $settings->get('general.tagline', '');
        $this->gaId = $settings->get('general.google_analytics_id');
    }

    public function render(): View
    {
        return view('core::layouts.public');
    }
}
