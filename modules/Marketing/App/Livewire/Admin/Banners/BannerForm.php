<?php

namespace Modules\Marketing\App\Livewire\Admin\Banners;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Marketing\App\Models\Banner;

#[Layout('core::layouts.admin')]
#[Title('Form Banner')]
class BannerForm extends Component
{
    public ?int $bannerId = null;
    public array $title = ['id' => '', 'en' => ''];
    public array $content = ['id' => '', 'en' => ''];
    public string $image = '';
    public string $url = '';
    public string $position = 'top';
    public ?string $start_date = null;
    public ?string $end_date = null;
    public bool $is_active = true;
    public int $sort_order = 0;

    public function mount(?int $bannerId = null): void
    {
        if ($bannerId) {
            $this->bannerId = $bannerId;
            $banner = Banner::findOrFail($bannerId);
            $this->title = ['id' => $banner->getTranslation('title', 'id'), 'en' => $banner->getTranslation('title', 'en')];
            $this->content = ['id' => $banner->getTranslation('content', 'id'), 'en' => $banner->getTranslation('content', 'en')];
            $this->image = $banner->image ?? '';
            $this->url = $banner->url ?? '';
            $this->position = $banner->position;
            $this->start_date = $banner->start_date?->format('Y-m-d\TH:i');
            $this->end_date = $banner->end_date?->format('Y-m-d\TH:i');
            $this->is_active = $banner->is_active;
            $this->sort_order = $banner->sort_order;
        }
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'position' => 'required|in:top,bottom,sidebar,hero',
        ]);

        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'image' => $this->image ?: null,
            'url' => $this->url ?: null,
            'position' => $this->position,
            'start_date' => $this->start_date ?: null,
            'end_date' => $this->end_date ?: null,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
        ];

        if ($this->bannerId) {
            Banner::findOrFail($this->bannerId)->update($data);
            session()->flash('success', 'Banner berhasil diperbarui.');
        } else {
            Banner::create($data);
            session()->flash('success', 'Banner berhasil dibuat.');
        }

        $this->redirect(route('admin.banners.index'));
    }

    public function render()
    {
        return view('marketing::livewire.admin.banners.banner-form');
    }
}
