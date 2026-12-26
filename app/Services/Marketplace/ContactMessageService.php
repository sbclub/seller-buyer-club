<?php

namespace App\Services\Marketplace;

use App\Enums\ContactMessageStatus;
use App\Models\ContactMessage;

class ContactMessageService
{
    public function __construct(private readonly CustomerSubmissionService $submissions) {}

    public function create(array $data): ContactMessage
    {
        $message = $this->submissions->store(
            ContactMessage::class,
            'reference_number',
            'CNT',
            [
                'inquiry_type' => $data['inquiry_type'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'subject' => $data['subject'],
                'message' => $data['message'],
                'status' => ContactMessageStatus::Open,
            ],
            $data['submission_token'] ?? null,
            ['email', 'subject', 'message'],
        );

        $this->submissions->confirm(
            $message,
            $message->email,
            'message',
            $message->reference_number,
            ['Subject' => $message->subject],
            route('admin.contact-messages.show', $message),
        );

        return $message;
    }
}
