<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\ContactMessageStoreRequest;
use App\Services\Marketplace\ContactMessageService;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function __construct(
        private readonly ContactMessageService $contactMessageService,
    ) {}

    public function store(ContactMessageStoreRequest $request): RedirectResponse
    {
        $this->contactMessageService->create($request->validated());

        return redirect()
            ->route('pages.contact')
            ->with('status', 'Thank you! Your message has been received. Our team will get back to you shortly.');
    }
}
