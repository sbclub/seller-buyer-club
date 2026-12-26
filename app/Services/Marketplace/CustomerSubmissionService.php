<?php

namespace App\Services\Marketplace;

use App\Notifications\StaffSubmissionAlert;
use App\Notifications\SubmissionReceived;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Throwable;

/**
 * Shared by contact messages, returns, inquiries and samples: one submission becomes one
 * record with one reference, however often the form is sent, and is confirmed by email.
 */
class CustomerSubmissionService
{
    /** Identical content sent again within this time is treated as a retry. */
    private const RETRY_MINUTES = 10;

    /**
     * @param  class-string<Model>  $model
     * @param  array<string, mixed>  $attributes
     * @param  list<string>  $identifiedBy  attributes that must all match for a retry
     */
    public function store(
        string $model,
        string $referenceColumn,
        string $prefix,
        array $attributes,
        ?string $token,
        array $identifiedBy,
        ?Closure $afterCreate = null,
    ): Model {
        $attributes['user_id'] = auth()->id();

        if ($existing = $this->findRetry($model, $attributes, $token, $identifiedBy)) {
            return $existing;
        }

        // The same page can be edited and sent again; that is a new submission.
        if ($token !== null && $model::withTrashed()->where('submission_token', $token)->exists()) {
            $token = null;
        }

        try {
            return DB::transaction(function () use ($model, $referenceColumn, $prefix, $attributes, $token, $afterCreate) {
                $record = $model::query()->create([
                    ...$attributes,
                    $referenceColumn => $this->reference($model, $referenceColumn, $prefix),
                    'submission_token' => $token,
                ]);

                if ($afterCreate) {
                    $afterCreate($record);
                }

                return $record;
            });
        } catch (UniqueConstraintViolationException $exception) {
            // A double click: the other request saved it a moment earlier.
            return $this->findRetry($model, $attributes, $token, $identifiedBy) ?? throw $exception;
        }
    }

    /**
     * Emails the customer once. A mail failure never loses the submission: it is already in
     * the queue, and the page shows the reference either way.
     *
     * @param  array<string, string|null>  $details
     */
    public function confirm(Model $record, string $email, string $kind, string $reference, array $details, string $adminUrl): void
    {
        if ($record->confirmation_sent_at === null) {
            try {
                Notification::route('mail', $email)->notify(new SubmissionReceived($kind, $reference, array_filter($details)));

                // The log mailer only writes to a file, so nothing was delivered.
                if (config('mail.default') !== 'log') {
                    $record->forceFill(['confirmation_sent_at' => now()])->saveQuietly();
                }
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        $inbox = config('sbc.support.staff_inbox');

        if ($record->wasRecentlyCreated && filled($inbox)) {
            try {
                Notification::route('mail', $inbox)->notify(new StaffSubmissionAlert($kind, $reference, $adminUrl));
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }

    /**
     * @return array{kind: string, reference: string, emailed_to: ?string}
     */
    public function receipt(Model $record, string $kind, string $reference, string $email): array
    {
        return [
            'kind' => $kind,
            'reference' => $reference,
            'emailed_to' => $record->confirmation_sent_at ? $email : null,
        ];
    }

    private function findRetry(string $model, array $attributes, ?string $token, array $identifiedBy): ?Model
    {
        $query = $model::query()->where(function ($query) use ($token) {
            $query->where('created_at', '>=', now()->subMinutes(self::RETRY_MINUTES));

            if ($token !== null) {
                $query->orWhere('submission_token', $token);
            }
        });

        foreach ($identifiedBy as $column) {
            $query->where($column, $attributes[$column] ?? null);
        }

        return $query->oldest()->first();
    }

    private function reference(string $model, string $column, string $prefix): string
    {
        do {
            $reference = $prefix.'-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while ($model::withTrashed()->where($column, $reference)->exists());

        return $reference;
    }
}
