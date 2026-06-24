<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ManufacturerApprovalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ManufacturerIndexRequest;
use App\Http\Requests\Admin\ManufacturerStoreRequest;
use App\Http\Requests\Admin\ManufacturerUpdateRequest;
use App\Http\Requests\Admin\ManufacturerUpdateStatusRequest;
use App\Models\Manufacturer;
use App\Models\User;
use App\Services\Admin\ManufacturerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ManufacturerController extends Controller
{
    public function __construct(private readonly ManufacturerService $service) {}

    public function index(ManufacturerIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.manufacturers.index', [
            'manufacturers' => $this->service->paginate(
                $filters,
                (int) ($filters['per_page'] ?? 15),
            ),
            'statuses' => ManufacturerApprovalStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Manufacturer::class);

        return view('admin.manufacturers.create', [
            'manufacturer' => new Manufacturer,
            'users' => User::whereDoesntHave('manufacturer')->orderBy('name')->get(),
            'statuses' => ManufacturerApprovalStatus::cases(),
        ]);
    }

    public function store(ManufacturerStoreRequest $request): RedirectResponse
    {
        $manufacturer = $this->service->create($request->validated());

        return redirect()
            ->route('admin.manufacturers.show', $manufacturer)
            ->with('status', 'Manufacturer created successfully.');
    }

    public function show(Manufacturer $manufacturer): View
    {
        $this->authorize('view', $manufacturer);

        $manufacturer->load([
            'user',
            'addresses',
            'contacts',
            'documents.verifier',
            'socialLinks',
            'products.category',
            'verifications.performer',
            'approver',
        ]);

        $activities = Activity::forSubject($manufacturer)
            ->with('causer')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.manufacturers.show', [
            'manufacturer' => $manufacturer,
            'activities' => $activities,
            'statuses' => ManufacturerApprovalStatus::cases(),
        ]);
    }

    public function edit(Manufacturer $manufacturer): View
    {
        $this->authorize('update', $manufacturer);

        $manufacturer->load(['registeredAddress', 'factoryAddress', 'socialLinks', 'documents']);

        return view('admin.manufacturers.edit', [
            'manufacturer' => $manufacturer,
            'users' => User::whereDoesntHave('manufacturer')
                ->orWhere('id', $manufacturer->user_id)
                ->orderBy('name')
                ->get(),
            'statuses' => ManufacturerApprovalStatus::cases(),
        ]);
    }

    public function update(ManufacturerUpdateRequest $request, Manufacturer $manufacturer): RedirectResponse
    {
        $this->service->update($manufacturer, $request->validated());

        return redirect()
            ->route('admin.manufacturers.show', $manufacturer)
            ->with('status', 'Manufacturer updated successfully.');
    }

    public function updateStatus(ManufacturerUpdateStatusRequest $request, Manufacturer $manufacturer): RedirectResponse
    {
        $validated = $request->validated();

        $this->service->updateStatus(
            $manufacturer,
            $validated['approval_status'],
            $validated['remarks'] ?? null,
        );

        return redirect()
            ->route('admin.manufacturers.show', $manufacturer)
            ->with('status', 'Manufacturer status updated successfully.');
    }

    public function destroy(Manufacturer $manufacturer): RedirectResponse
    {
        $this->authorize('delete', $manufacturer);
        $this->service->delete($manufacturer);

        return redirect()
            ->route('admin.manufacturers.index')
            ->with('status', 'Manufacturer deleted successfully.');
    }
}
