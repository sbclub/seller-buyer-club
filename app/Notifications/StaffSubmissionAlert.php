<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells the staff inbox that something is waiting. Customer details stay in the admin panel.
 */
class StaffSubmissionAlert extends Notification
{
    public function __construct(
        public readonly string $kind,
        public readonly string $reference,
        private readonly string $adminUrl,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New {$this->kind} {$this->reference}")
            ->line("A new {$this->kind} is waiting for an owner.")
            ->action('Open in the admin panel', $this->adminUrl);
    }
}
