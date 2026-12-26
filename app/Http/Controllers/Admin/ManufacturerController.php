<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ManufacturerApprovalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ManufacturerIndexRequest;
use App\Http\Requests\Admin\ManufacturerStoreRequest;
use App\Http\Requests\Admin\ManufacturerUpdateRequest;
use App\Http\Requests\Admin\ManufacturerUpdateStatusRequest;
use App\Models\Manufacturer;
use App\Models\ManufacturerDocument;
use App\Services\Admin\AccountInvitationService;
use App\Services\Admin\ManufacturerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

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
            'statuses' => ManufacturerApprovalStatus::cases(),
        ]);
    }

    public function store(ManufacturerStoreRequest $request): RedirectResponse
    {
        try {
            $manufacturer = $this->service->create($request->validated());
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->failedSave($request, $exception, 'create');
        }

        return redirect()
            ->route('admin.manufacturers.show', $manufacturer)
            ->with('status', $manufacturer->isDraft()
                ? 'Private draft saved. It is not public and no invitation was sent.'
                : 'Manufacturer created successfully.');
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
            'missingFields' => $this->service->missingVerificationFields($manufacturer),
        ]);
    }

    public function edit(Manufacturer $manufacturer): View
    {
        $this->authorize('update', $manufacturer);

        $manufacturer->load(['user', 'registeredAddress', 'operatingAddress', 'factoryAddress', 'socialLinks', 'documents']);

        return view('admin.manufacturers.edit', [
            'manufacturer' => $manufacturer,
            'statuses' => ManufacturerApprovalStatus::cases(),
        ]);
    }

    public function update(ManufacturerUpdateRequest $request, Manufacturer $manufacturer): RedirectResponse
    {
        try {
            $manufacturer = $this->service->update($manufacturer, $request->validated());
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->failedSave($request, $exception, 'update');
        }

        return redirect()
            ->route('admin.manufacturers.show', $manufacturer)
            ->with('status', $manufacturer->isDraft() ? 'Private draft saved.' : 'Manufacturer updated successfully.');
    }

    public function invite(Manufacturer $manufacturer, AccountInvitationService $invitations): RedirectResponse
    {
        $this->authorize('update', $manufacturer);
        $invitations->inviteManufacturer($manufacturer);

        return redirect()
            ->route('admin.manufacturers.show', $manufacturer)
            ->with('status', "Activation invitation sent to {$manufacturer->fresh()->user->email}.");
    }

    public function document(Manufacturer $manufacturer, ManufacturerDocument $document): StreamedResponse
    {
        $this->authorize('view', $manufacturer);
        abort_unless($document->manufacturer_id === $manufacturer->id, 404);
        abort_unless(Storage::disk($document->disk)->exists($document->file_path), 404);

        return Storage::disk($document->disk)->response(
            $document->file_path,
            $document->original_file_name,
            ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'],
        );
    }

    private function failedSave(Request $request, Throwable $exception, string $action): RedirectResponse
    {
        report($exception);

        return back()
            ->withInput($request->except(['password', 'password_confirmation']))
            ->withErrors([
                'form' => "The manufacturer could not be {$action}d because of an unexpected error. Nothing was saved. Please try again, and if it keeps happening check the application log.",
            ]);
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
