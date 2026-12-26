<?php

namespace App\Services\Marketplace;

use App\Enums\ReturnRequestStatus;
use App\Models\ReturnRequest;
use App\Models\ReturnRequestAttachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ReturnRequestService
{
    public function __construct(private readonly CustomerSubmissionService $submissions) {}

    public function create(array $data): ReturnRequest
    {
        $stored = [];

        try {
            $return = $this->submissions->store(
                ReturnRequest::class,
                'reference_number',
                'RET',
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'order_id' => $data['order_id'],
                    'reason' => $data['reason'],
                    // The form shows and collects local time; the database keeps UTC.
                    'delivered_at' => Carbon::parse($data['delivered_at'], config('app.display_timezone'))->utc(),
                    'report_window_hours' => (int) config('sbc.returns.report_window_hours'),
                    'status' => ReturnRequestStatus::Open,
                ],
                $data['submission_token'] ?? null,
                ['email', 'order_id', 'reason'],
                function (ReturnRequest $return) use ($data, &$stored) {
                    foreach ($data['evidence'] ?? [] as $file) {
                        $stored[] = $this->storeEvidence($return, $file);
                    }
                },
            );
        } catch (Throwable $exception) {
            Storage::disk(ReturnRequestAttachment::DISK)->delete($stored);

            throw $exception;
        }

        $files = $return->attachments()->count();

        $this->submissions->confirm(
            $return,
            $return->email,
            'return request',
            $return->reference_number,
            [
                'Order' => $return->order_id,
                'Evidence received' => $files === 0
                    ? 'none yet – reply to this email with photos of the problem'
                    : $files.' '.Str::plural('file', $files),
                'Reporting window' => config('sbc.returns.report_window_hours').' hours after delivery',
            ],
            route('admin.return-requests.show', $return),
        );

        return $return;
    }

    private function storeEvidence(ReturnRequest $return, UploadedFile $file): string
    {
        $path = $file->store("return-evidence/{$return->id}", ReturnRequestAttachment::DISK);

        if ($path === false) {
            throw new RuntimeException('The evidence file could not be stored.');
        }

        $return->attachments()->create([
            'file_path' => $path,
            'original_file_name' => Str::limit($file->getClientOriginalName(), 200, ''),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return $path;
    }
}
