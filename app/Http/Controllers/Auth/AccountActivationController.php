<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AccountActivationController extends Controller
{
    public function create(Request $request, string $token): View
    {
        return view('auth.activate', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::broker('invitations')->reset($credentials, function (User $user, string $password) {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
                'email_verified_at' => now(),
            ]);

            // A supplier becomes active when its profile is approved, not when it signs in.
            if ($user->buyer && $user->status === UserStatus::PENDING->value) {
                $user->status = UserStatus::ACTIVE->value;
            }

            $user->save();
        });

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'This invitation link is no longer valid. Ask the SBC team to send a new one.',
            ]);
        }

        return redirect()->route('login')->with('status', 'Your account is ready. Sign in with your new password.');
    }
}
