<?php

namespace Modules\Service\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Core\App\Enums\Status;
use Modules\Service\App\Models\Service;
use Modules\Service\App\Models\ServiceBenefit;
use Modules\Service\App\Models\ServiceCategory;

#[Layout('core::layouts.admin')]
#[Title('Form Layanan')]
class ServiceForm extends Component
{
    public ?int $serviceId = null;

    public ?int $service_category_id = null;
    public array $title = ['id' => '', 'en' => ''];
    public string $slug = '';
    public array $excerpt = ['id' => '', 'en' => ''];
    public array $content = ['id' => '', 'en' => ''];
    public array $meta_title = ['id' => '', 'en' => ''];
    public array $meta_description = ['id' => '', 'en' => ''];
    public string $icon = '';
    public string $status = 'draft';
    public int $sort_order = 0;
    public bool $is_featured = false;
    public ?string $published_at = null;

    // Benefits management
    public array $benefits = [];

    public function mount(?int $serviceId = null): void
    {
        if ($serviceId) {
            $service = Service::with('benefits')->findOrFail($serviceId);
            $this->serviceId = $service->id;
            $this->service_category_id = $service->service_category_id;
            $this->title = ['id' => $service->getTranslation('title', 'id', false) ?? '', 'en' => $service->getTranslation('title', 'en', false) ?? ''];
            $this->slug = $service->slug;
            $this->excerpt = ['id' => $service->getTranslation('excerpt', 'id', false) ?? '', 'en' => $service->getTranslation('excerpt', 'en', false) ?? ''];
            $this->content = ['id' => $service->getTranslation('content', 'id', false) ?? '', 'en' => $service->getTranslation('content', 'en', false) ?? ''];
            $this->meta_title = ['id' => $service->getTranslation('meta_title', 'id', false) ?? '', 'en' => $service->getTranslation('meta_title', 'en', false) ?? ''];
            $this->meta_description = ['id' => $service->getTranslation('meta_description', 'id', false) ?? '', 'en' => $service->getTranslation('meta_description', 'en', false) ?? ''];
            $this->icon = $service->icon ?? '';
            $this->status = $service->status->value;
            $this->sort_order = $service->sort_order;
            $this->is_featured = $service->is_featured;
            $this->published_at = $service->published_at?->format('Y-m-d\TH:i');

            // Load existing benefits
            foreach ($service->benefits as $benefit) {
                $this->benefits[] = [
                    'id' => $benefit->id,
                    'title' => ['id' => $benefit->getTranslation('title', 'id', false) ?? '', 'en' => $benefit->getTranslation('title', 'en', false) ?? ''],
                    'description' => ['id' => $benefit->getTranslation('description', 'id', false) ?? '', 'en' => $benefit->getTranslation('description', 'en', false) ?? ''],
                    'icon' => $benefit->icon ?? '',
                    'sort_order' => $benefit->sort_order,
                ];
            }
        }
    }

    public function addBenefit(): void
    {
        $this->benefits[] = [
            'id' => null,
            'title' => ['id' => '', 'en' => ''],
            'description' => ['id' => '', 'en' => ''],
            'icon' => '',
            'sort_order' => count($this->benefits),
        ];
    }

    public function removeBenefit(int $index): void
    {
        $benefit = $this->benefits[$index] ?? null;

        // If it has an ID, delete from database
        if ($benefit && !empty($benefit['id'])) {
            ServiceBenefit::find($benefit['id'])?->delete();
        }

        unset($this->benefits[$index]);
        $this->benefits = array_values($this->benefits);
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'service_category_id' => 'nullable|exists:service_categories,id',
            'status' => 'required|string|in:draft,published,archived',
            'sort_order' => 'integer|min:0',
            'benefits.*.title.id' => 'required|string|max:255',
        ], [
            'title.id.required' => 'Judul (Indonesia) wajib diisi.',
            'benefits.*.title.id.required' => 'Judul benefit (Indonesia) wajib diisi.',
        ]);

        $data = [
            'service_category_id' => $this->service_category_id,
            'title' => $this->title,
            'slug' => $this->slug ?: null,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'icon' => $this->icon ?: null,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at ?: null,
        ];

        if ($this->serviceId) {
            $service = Service::findOrFail($this->serviceId);
            $service->update($data);
        } else {
            $service = Service::create($data);
        }

        // Sync benefits
        $existingBenefitIds = [];
        foreach ($this->benefits as $index => $benefitData) {
            if (!empty($benefitData['id'])) {
                $benefit = ServiceBenefit::find($benefitData['id']);
                if ($benefit) {
                    $benefit->update([
                        'title' => $benefitData['title'],
                        'description' => $benefitData['description'],
                        'icon' => $benefitData['icon'] ?: null,
                        'sort_order' => $index,
                    ]);
                    $existingBenefitIds[] = $benefit->id;
                }
            } else {
                $newBenefit = $service->benefits()->create([
                    'title' => $benefitData['title'],
                    'description' => $benefitData['description'],
                    'icon' => $benefitData['icon'] ?: null,
                    'sort_order' => $index,
                ]);
                $existingBenefitIds[] = $newBenefit->id;
            }
        }

        // Remove benefits that were removed from the form
        $service->benefits()->whereNotIn('id', $existingBenefitIds)->delete();

        session()->flash('success', $this->serviceId ? 'Layanan berhasil diperbarui.' : 'Layanan berhasil ditambahkan.');
        $this->redirect(route('admin.services.index'), navigate: true);
    }

    public function getCategoriesProperty()
    {
        return ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function render()
    {
        return view('service::livewire.admin.services.service-form', [
            'categories' => $this->categories,
            'statuses' => Status::cases(),
        ]);
    }
}
