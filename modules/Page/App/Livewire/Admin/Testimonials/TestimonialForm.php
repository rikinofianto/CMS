<?php

namespace Modules\Page\App\Livewire\Admin\Testimonials;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Page\App\Models\Testimonial;

#[Layout('core::layouts.admin')]
#[Title('Form Testimoni')]
class TestimonialForm extends Component
{
    use WithFileUploads;

    public ?int $testimonialId = null;

    public string $author_name = '';
    public string $author_position = '';
    public string $company = '';
    public array $content = ['id' => '', 'en' => ''];
    public int $rating = 5;
    public int $sort_order = 0;
    public bool $is_active = true;
    public $photo;
    public ?string $existingPhoto = null;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $testimonial = Testimonial::findOrFail($id);
            $this->testimonialId = $testimonial->id;
            $this->author_name = $testimonial->author_name;
            $this->author_position = $testimonial->author_position ?? '';
            $this->company = $testimonial->company ?? '';
            $this->content = ['id' => $testimonial->getTranslation('content', 'id', false) ?? '', 'en' => $testimonial->getTranslation('content', 'en', false) ?? ''];
            $this->rating = $testimonial->rating;
            $this->sort_order = $testimonial->sort_order;
            $this->is_active = $testimonial->is_active;
            $this->existingPhoto = $testimonial->getFirstMediaUrl('photo') ?: null;
        }
    }

    public function save(): void
    {
        $this->validate([
            'author_name' => 'required|string|max:255',
            'content.id' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'photo' => 'nullable|image|max:2048',
        ], [
            'author_name.required' => 'Nama penulis wajib diisi.',
            'content.id.required' => 'Konten (Indonesia) wajib diisi.',
        ]);

        $data = [
            'author_name' => $this->author_name,
            'author_position' => $this->author_position ?: null,
            'company' => $this->company ?: null,
            'content' => $this->content,
            'rating' => $this->rating,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->testimonialId) {
            $testimonial = Testimonial::findOrFail($this->testimonialId);
            $testimonial->update($data);
        } else {
            $testimonial = Testimonial::create($data);
        }

        if ($this->photo) {
            $testimonial->clearMediaCollection('photo');
            $testimonial->addMedia($this->photo->getRealPath())
                ->usingFileName($this->photo->getClientOriginalName())
                ->toMediaCollection('photo');
        }

        session()->flash('success', $this->testimonialId ? 'Testimoni berhasil diperbarui.' : 'Testimoni berhasil ditambahkan.');
        $this->redirect(route('admin.testimonials.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.testimonials.testimonial-form');
    }
}
