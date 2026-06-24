<?php

namespace App\Policies;

use App\Models\ProductInquiry;
use App\Models\User;

class ProductInquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('inquiry.view');
    }

    public function view(User $user, ProductInquiry $inquiry): bool
    {
        return $user->can('inquiry.view');
    }

    public function update(User $user, ProductInquiry $inquiry): bool
    {
        return $user->can('inquiry.update');
    }
}
