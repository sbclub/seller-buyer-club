<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SampleRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SampleRequestIndexRequest;
use App\Http\Requests\Admin\SampleRequestUpdateStatusRequest;
use App\Models\SampleRequest;
use App\Services\Admin\SampleRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SampleRequestController extends Controller
{
    public function __construct(private readonly SampleRequestService $service) {}

    public function index(SampleRequestIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.sample-requests.index', [
            'sampleRequests' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
            'statuses' => SampleRequestStatus::cases(),
        ]);
    }

    public function show(SampleRequest $sampleRequest): View
    {
        $this->authorize('view', $sampleRequest);

        $sampleRequest->load(['product.manufacturer', 'manufacturer', 'buyer.user', 'assignee']);

        return view('admin.sample-requests.show', [
            'sampleRequest' => $sampleRequest,
            'statuses' => SampleRequestStatus::cases(),
        ]);
    }

    public function updateStatus(SampleRequestUpdateStatusRequest $request, SampleRequest $sampleRequest): RedirectResponse
    {
        $validated = $request->validated();

        $this->service->updateStatus(
            $sampleRequest,
            SampleRequestStatus::from($validated['status']),
            $validated['rejection_reason'] ?? null,
        );

        return redirect()
            ->route('admin.sample-requests.show', $sampleRequest)
            ->with('status', 'Sample request status updated successfully.');
    }
}
