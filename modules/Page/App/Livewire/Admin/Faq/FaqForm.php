<?php

namespace Modules\Page\App\Livewire\Admin\Faq;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Modules\Page\App\Models\Faq;

#[Layout('core::layouts.admin')]
#[Title('Form FAQ')]
class FaqForm extends Component
{
    public ?int $faqId = null;

    public array $question = ['id' => '', 'en' => ''];
    public array $answer = ['id' => '', 'en' => ''];
    public string $category = '';
    public int $sort_order = 0;
    public bool $is_active = true;

    public function mount(?int $id = null): void
    {
        if ($id) {
            $faq = Faq::findOrFail($id);
            $this->faqId = $faq->id;
            $this->question = ['id' => $faq->getTranslation('question', 'id', false) ?? '', 'en' => $faq->getTranslation('question', 'en', false) ?? ''];
            $this->answer = ['id' => $faq->getTranslation('answer', 'id', false) ?? '', 'en' => $faq->getTranslation('answer', 'en', false) ?? ''];
            $this->category = $faq->category ?? '';
            $this->sort_order = $faq->sort_order;
            $this->is_active = $faq->is_active;
        }
    }

    public function save(): void
    {
        $this->validate([
            'question.id' => 'required|string|max:500',
            'answer.id' => 'required|string',
        ], [
            'question.id.required' => 'Pertanyaan (Indonesia) wajib diisi.',
            'answer.id.required' => 'Jawaban (Indonesia) wajib diisi.',
        ]);

        $data = [
            'question' => $this->question,
            'answer' => $this->answer,
            'category' => $this->category ?: null,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->faqId) {
            Faq::findOrFail($this->faqId)->update($data);
        } else {
            Faq::create($data);
        }

        session()->flash('success', $this->faqId ? 'FAQ berhasil diperbarui.' : 'FAQ berhasil ditambahkan.');
        $this->redirect(route('admin.faq.index'), navigate: true);
    }

    public function render()
    {
        return view('page::livewire.admin.faq.faq-form');
    }
}
