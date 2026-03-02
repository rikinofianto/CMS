<?php

namespace Modules\Notification\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewFormSubmission extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $data
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pesan Baru dari ' . $this->data['name'])
            ->greeting('Pesan Masuk Baru!')
            ->line('Nama: ' . $this->data['name'])
            ->line('Email: ' . $this->data['email'])
            ->line('Subject: ' . ($this->data['subject'] ?? '-'))
            ->line('Pesan: ' . $this->data['message'])
            ->action('Lihat Pesan', url('/admin/submissions/' . ($this->data['submission_id'] ?? '')));
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'new_submission',
            'title' => 'Pesan baru dari ' . $this->data['name'],
            'message' => $this->data['subject'] ?? \Illuminate\Support\Str::limit($this->data['message'], 80),
            'url' => '/admin/submissions/' . ($this->data['submission_id'] ?? ''),
        ];
    }
}
