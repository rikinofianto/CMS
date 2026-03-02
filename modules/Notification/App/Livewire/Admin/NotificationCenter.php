<?php

namespace Modules\Notification\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('core::layouts.admin')]
#[Title('Pusat Notifikasi')]
class NotificationCenter extends Component
{
    use WithPagination;

    public string $filter = 'all';

    public function markAsRead(string $id): void
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();
        $notification?->markAsRead();
    }

    public function markAllAsRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
        session()->flash('success', 'Semua notifikasi ditandai sebagai sudah dibaca.');
    }

    public function deleteNotification(string $id): void
    {
        auth()->user()->notifications()->where('id', $id)->delete();
        session()->flash('success', 'Notifikasi berhasil dihapus.');
    }

    public function getNotificationsProperty()
    {
        $query = auth()->user()->notifications();
        if ($this->filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($this->filter === 'read') {
            $query->whereNotNull('read_at');
        }
        return $query->paginate(15);
    }

    public function getUnreadCountProperty(): int
    {
        return auth()->user()->unreadNotifications()->count();
    }

    public function render()
    {
        return view('notification::livewire.admin.notification-center', [
            'notifications' => $this->notifications,
            'unreadCount' => $this->unreadCount,
        ]);
    }
}
