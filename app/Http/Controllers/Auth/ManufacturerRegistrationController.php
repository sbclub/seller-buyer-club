<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ManufacturerRegisterRequest;
use App\Services\Auth\ManufacturerRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ManufacturerRegistrationController extends Controller
{
    public function __construct(private readonly ManufacturerRegistrationService $registrationService) {}

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(ManufacturerRegisterRequest $request): RedirectResponse
    {
        $payload = $request->validated();
        $payload['brand_logo'] = $request->file('brand_logo');

        $manufacturer = $this->registrationService->register($payload);

        Auth::login($manufacturer->user);

        return redirect()
            ->route('manufacturer.pending')
            ->with('status', 'Your manufacturer application has been submitted. Our team will review your profile shortly.');
    }

    public function pending(): View
    {
        $manufacturer = Auth::user()?->manufacturer;

        abort_unless($manufacturer, 404);

        return view('auth.manufacturer-pending', compact('manufacturer'));
    }
}
