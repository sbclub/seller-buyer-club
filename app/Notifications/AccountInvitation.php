<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountInvitation extends Notification
{
    public function __construct(
        private readonly string $token,
        private readonly string $accountType,
        private readonly string $companyName,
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
        $hours = (int) (config('auth.passwords.invitations.expire') / 60);

        return (new MailMessage)
            ->subject('Set up your Seller Buyer Club account')
            ->greeting("Hello {$notifiable->name},")
            ->line("A {$this->accountType} account for {$this->companyName} has been prepared on Seller Buyer Club.")
            ->line('Choose a password to confirm that this email address is yours and to sign in.')
            ->action('Set up my account', route('account.activate', ['token' => $this->token, 'email' => $notifiable->email]))
            ->line("The link works for {$hours} hours. If you did not expect this email you can ignore it.");
    }
}
