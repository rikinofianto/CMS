<?php

namespace Modules\ActivityLog\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Core\App\Models\User;
use Spatie\Activitylog\Models\Activity;

#[Layout('core::layouts.admin')]
#[Title('Log Aktivitas')]
class ActivityBrowser extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';
    public string $userId = '';
    public string $event = '';
    public string $subjectType = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    public function updatingSearch(): void { $this->resetPage(); }

    public function getActivitiesProperty()
    {
        $query = Activity::with('causer')->latest();

        if ($this->search) {
            $query->where('description', 'like', '%' . $this->search . '%');
        }
        if ($this->userId) {
            $query->where('causer_id', $this->userId)->where('causer_type', User::class);
        }
        if ($this->event) {
            $query->where('event', $this->event);
        }
        if ($this->subjectType) {
            $query->where('subject_type', 'like', '%' . $this->subjectType . '%');
        }
        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        return $query->paginate(20);
    }

    public function getUsersProperty()
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'userId', 'event', 'subjectType', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function render()
    {
        return view('activitylog::livewire.admin.activity-browser', [
            'activities' => $this->activities,
            'users' => $this->users,
        ]);
    }
}
