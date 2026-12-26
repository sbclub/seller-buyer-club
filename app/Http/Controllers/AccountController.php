<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\ProductInquiry;
use App\Models\ReturnRequest;
use App\Models\SampleRequest;
use App\Models\User;
use App\Rules\PhoneNumber;
use App\Support\AdminArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * The signed-in person's own page. Buyers see their requests, suppliers their status and
 * products; staff are sent to the admin panel. Nobody can see another customer's records.
 */
class AccountController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($adminHome = AdminArea::homeFor($user)) {
            return redirect($adminHome);
        }

        return view('account.show', [
            'user' => $user->load(['buyer', 'manufacturer']),
            'supplierProducts' => $user->manufacturer?->products()->with(['inventory', 'pricingTiers'])->latest()->limit(50)->get(),
            'cases' => $this->ownCases($user),
        ]);
    }

    /** Profile and password inside the admin layout, for staff. */
    public function adminProfile(Request $request): View|RedirectResponse
    {
        return AdminArea::homeFor($request->user())
            ? view('admin.profile', ['user' => $request->user()])
            : redirect()->route('account');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $request->merge(['phone' => PhoneNumber::normalize($request->input('phone'))]);

        $user->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', new PhoneNumber, Rule::unique('users')->ignore($user)],
        ]));

        return back()->with('status', 'Your details were saved.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update(['password' => $validated['password']]);
        $request->session()->regenerate();

        return back()->with('status', 'Your password was changed.');
    }

    /**
     * @return array<string, array{title: string, reference: string, rows: \Illuminate\Support\Collection}>
     */
    private function ownCases(User $user): array
    {
        $owned = fn (string $model) => $model::query()
            ->where(fn ($query) => $query
                ->where('user_id', $user->id)
                ->when($user->buyer && in_array($model, [ProductInquiry::class, SampleRequest::class], true), fn ($own) => $own->orWhere('buyer_id', $user->buyer->id)))
            ->latest()
            ->limit(50);

        return [
            'inquiries' => ['title' => 'Inquiries and quote requests', 'reference' => 'inquiry_number', 'rows' => $owned(ProductInquiry::class)->with(['product', 'category'])->get()],
            'samples' => ['title' => 'Sample requests', 'reference' => 'request_number', 'rows' => $owned(SampleRequest::class)->with('product')->get()],
            'returns' => ['title' => 'Returns and exchanges', 'reference' => 'reference_number', 'rows' => $owned(ReturnRequest::class)->get()],
            'messages' => ['title' => 'Messages to SBC', 'reference' => 'reference_number', 'rows' => $owned(ContactMessage::class)->get()],
        ];
    }
}
