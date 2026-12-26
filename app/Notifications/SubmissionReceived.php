<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionReceived extends Notification
{
    /**
     * @param  array<string, string>  $details
     */
    public function __construct(
        public readonly string $kind,
        public readonly string $reference,
        private readonly array $details,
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
        $mail = (new MailMessage)
            ->replyTo(config('sbc.support.teams.general.email'))
            ->subject("We received your {$this->kind} – {$this->reference}")
            ->greeting('Thank you for contacting Seller Buyer Club')
            ->line("Your {$this->kind} is with our team. Your reference is **{$this->reference}**.");

        foreach ($this->details as $label => $value) {
            $mail->line("{$label}: {$value}");
        }

        return $mail
            ->line('SBC handles every request itself and will reply to this email address. Quote the reference if you contact us again.')
            ->salutation('Seller Buyer Club');
    }
}
