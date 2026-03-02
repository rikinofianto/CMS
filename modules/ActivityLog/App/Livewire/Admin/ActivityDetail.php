<?php

namespace Modules\ActivityLog\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;

#[Layout('core::layouts.admin')]
#[Title('Detail Aktivitas')]
class ActivityDetail extends Component
{
    public Activity $activity;

    public function mount(int $activityId): void
    {
        $this->activity = Activity::with('causer', 'subject')->findOrFail($activityId);
    }

    public function render()
    {
        return view('activitylog::livewire.admin.activity-detail');
    }
}
