<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactMessageStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactMessageIndexRequest;
use App\Http\Requests\Admin\ContactMessageUpdateStatusRequest;
use App\Models\ContactMessage;
use App\Services\Admin\ContactMessageAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function __construct(private readonly ContactMessageAdminService $service) {}

    public function index(ContactMessageIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.contact-messages.index', [
            'contactMessages' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
            'statuses' => ContactMessageStatus::cases(),
            'inquiryTypes' => ContactMessage::inquiryTypeOptions(),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        $this->authorize('view', $contactMessage);

        return view('admin.contact-messages.show', [
            'contactMessage' => $contactMessage->load('assignee'),
            'statuses' => ContactMessageStatus::cases(),
        ]);
    }

    public function updateStatus(ContactMessageUpdateStatusRequest $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validated();

        $this->service->updateStatus($contactMessage, ContactMessageStatus::from($validated['status']));

        return redirect()
            ->route('admin.contact-messages.show', $contactMessage)
            ->with('status', 'Contact message status updated successfully.');
    }
}
