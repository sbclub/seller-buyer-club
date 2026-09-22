<?php

namespace App\Services\Marketplace;

use App\Enums\ReturnRequestStatus;
use App\Models\ReturnRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReturnRequestService
{
    public function create(array $data): ReturnRequest
    {
        return DB::transaction(function () use ($data) {
            return ReturnRequest::query()->create([
                'reference_number' => $this->generateReferenceNumber(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'order_id' => $data['order_id'],
                'reason' => $data['reason'],
                'status' => ReturnRequestStatus::Open,
            ]);
        });
    }

    private function generateReferenceNumber(): string
    {
        do {
            $number = 'RET-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (ReturnRequest::query()->where('reference_number', $number)->exists());

        return $number;
    }
}
