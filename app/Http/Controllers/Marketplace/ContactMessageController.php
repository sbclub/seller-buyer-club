<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\ContactMessageStoreRequest;
use App\Services\Marketplace\ContactMessageService;
use App\Services\Marketplace\CustomerSubmissionService;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function __construct(
        private readonly ContactMessageService $contactMessageService,
        private readonly CustomerSubmissionService $submissions,
    ) {}

    public function store(ContactMessageStoreRequest $request): RedirectResponse
    {
        $message = $this->contactMessageService->create($request->validated());

        return redirect()
            ->route('pages.contact')
            ->with('submission', $this->submissions->receipt($message, 'message', $message->reference_number, $message->email));
    }
}
