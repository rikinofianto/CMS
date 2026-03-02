<?php

namespace Modules\Seo\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Seo\App\Services\SitemapService;

#[Layout('core::layouts.admin')]
#[Title('Sitemap')]
class SitemapManager extends Component
{
    public ?string $lastGenerated = null;
    public ?int $fileSize = null;
    public string $output = '';

    public function mount(): void
    {
        $this->checkSitemap();
    }

    protected function checkSitemap(): void
    {
        $path = public_path('sitemap.xml');
        if (file_exists($path)) {
            $this->lastGenerated = date('d M Y H:i:s', filemtime($path));
            $this->fileSize = filesize($path);
        }
    }

    public function generate(): void
    {
        try {
            $service = new SitemapService();
            $service->generate();
            $this->checkSitemap();
            $this->output = 'Sitemap berhasil di-generate!';
            session()->flash('success', 'Sitemap berhasil di-generate.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal generate sitemap: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('seo::livewire.admin.sitemap-manager');
    }
}
