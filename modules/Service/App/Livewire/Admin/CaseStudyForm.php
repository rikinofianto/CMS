<?php

namespace Modules\Service\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Service\App\Models\CaseStudy;
use Modules\Service\App\Models\Service;

#[Layout('core::layouts.admin')]
#[Title('Form Studi Kasus')]
class CaseStudyForm extends Component
{
    public ?int $caseStudyId = null;

    public ?int $service_id = null;
    public array $title = ['id' => '', 'en' => ''];
    public string $slug = '';
    public string $client_name = '';
    public array $content = ['id' => '', 'en' => ''];
    public array $result = ['id' => '', 'en' => ''];
    public int $sort_order = 0;
    public bool $is_active = true;
    public ?string $published_at = null;

    public function mount(?int $caseStudyId = null): void
    {
        if ($caseStudyId) {
            $caseStudy = CaseStudy::findOrFail($caseStudyId);
            $this->caseStudyId = $caseStudy->id;
            $this->service_id = $caseStudy->service_id;
            $this->title = ['id' => $caseStudy->getTranslation('title', 'id', false) ?? '', 'en' => $caseStudy->getTranslation('title', 'en', false) ?? ''];
            $this->slug = $caseStudy->slug;
            $this->client_name = $caseStudy->client_name ?? '';
            $this->content = ['id' => $caseStudy->getTranslation('content', 'id', false) ?? '', 'en' => $caseStudy->getTranslation('content', 'en', false) ?? ''];
            $this->result = ['id' => $caseStudy->getTranslation('result', 'id', false) ?? '', 'en' => $caseStudy->getTranslation('result', 'en', false) ?? ''];
            $this->sort_order = $caseStudy->sort_order;
            $this->is_active = $caseStudy->is_active;
            $this->published_at = $caseStudy->published_at?->format('Y-m-d\TH:i');
        }
    }

    public function save(): void
    {
        $this->validate([
            'title.id' => 'required|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'client_name' => 'nullable|string|max:255',
            'sort_order' => 'integer|min:0',
        ], [
            'title.id.required' => 'Judul (Indonesia) wajib diisi.',
        ]);

        $data = [
            'service_id' => $this->service_id,
            'title' => $this->title,
            'slug' => $this->slug ?: null,
            'client_name' => $this->client_name ?: null,
            'content' => $this->content,
            'result' => $this->result,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'published_at' => $this->published_at ?: null,
        ];

        if ($this->caseStudyId) {
            CaseStudy::findOrFail($this->caseStudyId)->update($data);
        } else {
            CaseStudy::create($data);
        }

        session()->flash('success', $this->caseStudyId ? 'Studi kasus berhasil diperbarui.' : 'Studi kasus berhasil ditambahkan.');
        $this->redirect(route('admin.case-studies.index'), navigate: true);
    }

    public function getServicesProperty()
    {
        return Service::orderBy('sort_order')->get();
    }

    public function render()
    {
        return view('service::livewire.admin.case-studies.case-study-form', [
            'services' => $this->services,
        ]);
    }
}
