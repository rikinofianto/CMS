<?php

namespace Modules\Page\App\Livewire\Public;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Page\App\Models\CompanyValue;
use Modules\Page\App\Models\Page;
use Modules\Page\App\Models\TeamMember;
use Modules\Page\App\Models\TimelineEvent;

#[Layout('core::layouts.public')]
class AboutPage extends Component
{
    public ?Page $page = null;
    public string $locale = 'id';

    public function mount(string $locale = 'id'): void
    {
        $this->locale = $locale;
        app()->setLocale($locale);

        $this->page = Page::where('slug', 'about')
            ->where('status', 'published')
            ->with('sections')
            ->first();
    }

    public function getValuesProperty()
    {
        return CompanyValue::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getTeamMembersProperty()
    {
        return TeamMember::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getTimelineEventsProperty()
    {
        return TimelineEvent::where('is_active', true)
            ->orderBy('year')
            ->orderBy('sort_order')
            ->get();
    }

    public function render()
    {
        return view('page::livewire.public.about', [
            'values' => $this->values,
            'teamMembers' => $this->teamMembers,
            'timelineEvents' => $this->timelineEvents,
        ])->title($this->page?->getTranslation('meta_title', $this->locale) ?: ($this->page?->getTranslation('title', $this->locale) ?: __('cms.about')));
    }
}
