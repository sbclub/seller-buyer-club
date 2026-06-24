<?php

namespace App\Policies;

use App\Models\Buyer;
use App\Models\User;

class BuyerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('buyer.view');
    }

    public function view(User $user, Buyer $buyer): bool
    {
        return $user->can('buyer.view');
    }

    public function create(User $user): bool
    {
        return $user->can('buyer.create');
    }

    public function update(User $user, Buyer $buyer): bool
    {
        return $user->can('buyer.update');
    }

    public function delete(User $user, Buyer $buyer): bool
    {
        return $user->can('buyer.delete');
    }
}
