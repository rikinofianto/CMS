<?php

namespace Modules\Contact\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Contact\App\Models\FormSubmission;
use Modules\Core\App\Services\SettingsService;
use Modules\Page\App\Models\Faq;
use Modules\Page\App\Models\Page;

#[Layout('core::layouts.public')]
class ContactPage extends Component
{
    public ?Page $page = null;
    public string $locale = 'id';

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';
    public bool $sent = false;
    public string $errorMessage = '';

    public function mount(string $locale = 'id'): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->page = Page::where('slug', 'contact')
            ->where('status', 'published')
            ->with('sections')
            ->first();
    }

    public function send(): void
    {
        $this->errorMessage = '';

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Rate limit: max 3 submissions per hour per IP
        $ip = request()->ip();
        $recentCount = FormSubmission::where('ip_address', $ip)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($recentCount >= 3) {
            $this->errorMessage = $this->locale === 'id'
                ? 'Anda telah mencapai batas pengiriman pesan. Silakan coba lagi nanti.'
                : 'You have reached the message submission limit. Please try again later.';
            return;
        }

        FormSubmission::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'source_page' => 'contact',
            'ip_address' => $ip,
            'user_agent' => request()->userAgent(),
            'status' => 'new',
        ]);

        $this->sent = true;
        $this->reset(['name', 'email', 'phone', 'subject', 'message']);
    }

    public function getContactInfoProperty(): array
    {
        $settings = app(SettingsService::class);
        return [
            'address' => $settings->get('contact.address'),
            'phone' => $settings->get('contact.phone'),
            'email' => $settings->get('contact.email'),
            'whatsapp' => $settings->get('contact.whatsapp'),
            'map_embed' => $settings->get('contact.map_embed'),
        ];
    }

    public function getSocialLinksProperty(): array
    {
        return app(SettingsService::class)->getSocialLinks();
    }

    public function getFaqsProperty()
    {
        return Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function render()
    {
        return view('contact::livewire.public.contact', [
            'contactInfo' => $this->contactInfo,
            'socialLinks' => $this->socialLinks,
            'faqs' => $this->faqs,
        ])->title($this->page?->getTranslation('meta_title', $this->locale) ?: ($this->page?->getTranslation('title', $this->locale) ?: __('cms.contact')));
    }
}
