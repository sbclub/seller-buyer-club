<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BuyerStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BuyerIndexRequest;
use App\Http\Requests\Admin\BuyerStoreRequest;
use App\Http\Requests\Admin\BuyerUpdateRequest;
use App\Http\Requests\Admin\BuyerUpdateStatusRequest;
use App\Models\Buyer;
use App\Models\User;
use App\Services\Admin\AccountInvitationService;
use App\Services\Admin\BuyerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class BuyerController extends Controller
{
    public function __construct(private readonly BuyerService $service) {}

    public function index(BuyerIndexRequest $request): View
    {
        $filters = $request->validated();

        return view('admin.buyers.index', [
            'buyers' => $this->service->paginate(
                $filters,
                (int) ($filters['per_page'] ?? 15),
            ),
            'stats' => $this->service->stats(),
            'statuses' => BuyerStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Buyer::class);

        return view('admin.buyers.create', [
            'buyer' => new Buyer,
            'users' => User::query()->eligibleBuyers()->orderBy('name')->get(),
            'statuses' => BuyerStatus::cases(),
        ]);
    }

    public function store(BuyerStoreRequest $request): RedirectResponse
    {
        $buyer = $this->service->create($request->validated());

        return redirect()
            ->route('admin.buyers.show', $buyer)
            ->with('status', $request->createsAccount()
                ? "Buyer created. An activation invitation was sent to {$buyer->user->email}."
                : 'Buyer created successfully.');
    }

    public function invite(Buyer $buyer, AccountInvitationService $invitations): RedirectResponse
    {
        $this->authorize('update', $buyer);
        $invitations->inviteBuyer($buyer);

        return redirect()
            ->route('admin.buyers.show', $buyer)
            ->with('status', "Activation invitation sent to {$buyer->user->email}.");
    }

    public function show(Buyer $buyer): View
    {
        $this->authorize('view', $buyer);

        $buyer->load(['user', 'addresses', 'contacts']);

        $activities = Activity::forSubject($buyer)
            ->with('causer')
            ->latest()
            ->limit(20)
            ->get();

        return view('admin.buyers.show', [
            'buyer' => $buyer,
            'activities' => $activities,
            'statuses' => BuyerStatus::cases(),
        ]);
    }

    public function edit(Buyer $buyer): View
    {
        $this->authorize('update', $buyer);

        $buyer->load(['billingAddress', 'shippingAddress', 'addresses', 'contacts']);

        return view('admin.buyers.edit', [
            'buyer' => $buyer,
            'users' => User::query()
                ->where(fn ($query) => $query->eligibleBuyers())
                ->orWhere('id', $buyer->user_id)
                ->orderBy('name')
                ->get(),
            'statuses' => BuyerStatus::cases(),
        ]);
    }

    public function update(BuyerUpdateRequest $request, Buyer $buyer): RedirectResponse
    {
        $this->service->update($buyer, $request->validated());

        return redirect()
            ->route('admin.buyers.show', $buyer)
            ->with('status', 'Buyer updated successfully.');
    }

    public function updateStatus(BuyerUpdateStatusRequest $request, Buyer $buyer): RedirectResponse
    {
        $status = $request->validated('status');

        $this->service->updateStatus(
            $buyer,
            $status instanceof BuyerStatus ? $status->value : (string) $status,
        );

        return redirect()
            ->route('admin.buyers.show', $buyer)
            ->with('status', 'Buyer status updated successfully.');
    }

    public function destroy(Buyer $buyer): RedirectResponse
    {
        $this->authorize('delete', $buyer);
        $this->service->delete($buyer);

        return redirect()
            ->route('admin.buyers.index')
            ->with('status', 'Buyer deleted successfully.');
    }
}
