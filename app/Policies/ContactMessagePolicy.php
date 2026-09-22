<?php

namespace App\Policies;

use App\Models\ContactMessage;
use App\Models\User;

class ContactMessagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('contact_message.view');
    }

    public function view(User $user, ContactMessage $contactMessage): bool
    {
        return $user->can('contact_message.view');
    }

    public function update(User $user, ContactMessage $contactMessage): bool
    {
        return $user->can('contact_message.update');
    }
}
