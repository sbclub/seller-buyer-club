<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ManufacturerRegisterRequest;
use App\Services\Auth\ManufacturerRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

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

        try {
            $manufacturer = $this->registrationService->register($payload);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->except(['password', 'password_confirmation', 'brand_logo']))
                ->withErrors([
                    'registration' => 'We could not complete your registration right now. Nothing was saved, so please try again in a few minutes. If the problem continues, contact our support team.',
                ]);
        }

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
