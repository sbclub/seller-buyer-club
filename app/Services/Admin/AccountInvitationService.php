<?php

namespace App\Services\Admin;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\UserStatus;
use App\Models\Buyer;
use App\Models\Manufacturer;
use App\Models\User;
use App\Notifications\AccountInvitation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Throwable;

/**
 * Creates sign-in accounts without staff ever choosing or knowing a password: the
 * person receives a link, sets their own, and proves they own the email address.
 */
class AccountInvitationService
{
    public function inviteManufacturer(Manufacturer $manufacturer): void
    {
        $user = $manufacturer->user ?? DB::transaction(function () use ($manufacturer) {
            $user = $this->createUser(
                name: $manufacturer->contact_person_name ?: $manufacturer->company_name,
                email: $manufacturer->email,
                phone: $manufacturer->phone,
                role: 'Manufacturer',
                status: $manufacturer->approval_status === ManufacturerApprovalStatus::Approved ? UserStatus::ACTIVE : UserStatus::PENDING,
            );

            $manufacturer->update(['user_id' => $user->id]);

            return $user;
        });

        $this->send($user, 'supplier', $manufacturer->company_name);
        $manufacturer->update(['invitation_sent_at' => now()]);
    }

    public function inviteBuyer(Buyer $buyer): void
    {
        $this->send($buyer->user, 'buyer', $buyer->company_name);
    }

    public function createUser(string $name, ?string $email, ?string $phone, string $role, UserStatus $status = UserStatus::PENDING): User
    {
        if (blank($email)) {
            throw ValidationException::withMessages(['email' => 'Add an email address first. The invitation is sent there.']);
        }

        $taken = User::withTrashed()->where('email', $email)->exists() ? 'email address'
            : (filled($phone) && User::withTrashed()->where('phone', $phone)->exists() ? 'phone number' : null);

        if ($taken) {
            throw ValidationException::withMessages(['email' => "Another account already uses this {$taken}, so a new one cannot be created."]);
        }

        Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone ?: null,
            // Unknown to everyone; the person sets their own through the invitation.
            'password' => Str::password(40),
            'status' => $status->value,
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function send(User $user, string $accountType, string $companyName): void
    {
        try {
            $user->notify(new AccountInvitation(
                Password::broker('invitations')->createToken($user),
                $accountType,
                $companyName,
            ));
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'email' => 'The account is ready but the invitation email could not be sent. Check the mail settings, then send it again.',
            ]);
        }
    }
}
