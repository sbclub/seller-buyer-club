<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReturnRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReturnRequestIndexRequest;
use App\Http\Requests\Admin\ReturnRequestUpdateStatusRequest;
use App\Models\ReturnRequest;
use App\Services\Admin\ReturnRequestAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReturnRequestController extends Controller
{
    public function __construct(private readonly ReturnRequestAdminService $service) {}

    public function index(ReturnRequestIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.return-requests.index', [
            'returnRequests' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
            'statuses' => ReturnRequestStatus::cases(),
        ]);
    }

    public function show(ReturnRequest $returnRequest): View
    {
        $this->authorize('view', $returnRequest);

        return view('admin.return-requests.show', [
            'returnRequest' => $returnRequest,
            'statuses' => ReturnRequestStatus::cases(),
        ]);
    }

    public function updateStatus(ReturnRequestUpdateStatusRequest $request, ReturnRequest $returnRequest): RedirectResponse
    {
        $validated = $request->validated();

        $this->service->updateStatus($returnRequest, ReturnRequestStatus::from($validated['status']));

        return redirect()
            ->route('admin.return-requests.show', $returnRequest)
            ->with('status', 'Return request status updated successfully.');
    }
}
