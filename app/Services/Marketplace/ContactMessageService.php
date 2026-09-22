<?php

namespace App\Services\Marketplace;

use App\Enums\ContactMessageStatus;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContactMessageService
{
    public function create(array $data): ContactMessage
    {
        return DB::transaction(function () use ($data) {
            return ContactMessage::query()->create([
                'reference_number' => $this->generateReferenceNumber(),
                'inquiry_type' => $data['inquiry_type'],
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'subject' => $data['subject'],
                'message' => $data['message'],
                'status' => ContactMessageStatus::Open,
            ]);
        });
    }

    private function generateReferenceNumber(): string
    {
        do {
            $number = 'CNT-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (ContactMessage::query()->where('reference_number', $number)->exists());

        return $number;
    }
}
