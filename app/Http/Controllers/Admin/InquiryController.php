<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InquiryIndexRequest;
use App\Http\Requests\Admin\InquiryUpdateStatusRequest;
use App\Models\ProductInquiry;
use App\Services\Admin\InquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function __construct(private readonly InquiryService $service) {}

    public function index(InquiryIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.inquiries.index', [
            'inquiries' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
            'statuses' => InquiryStatus::cases(),
        ]);
    }

    public function show(ProductInquiry $inquiry): View
    {
        $this->authorize('view', $inquiry);

        $inquiry->load(['product.manufacturer', 'manufacturer', 'buyer.user', 'assignee', 'category']);

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statuses' => InquiryStatus::cases(),
        ]);
    }

    public function updateStatus(InquiryUpdateStatusRequest $request, ProductInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validated();

        $this->service->updateStatus($inquiry, InquiryStatus::from($validated['status']));

        return redirect()
            ->route('admin.inquiries.show', $inquiry)
            ->with('status', 'Inquiry status updated successfully.');
    }
}
