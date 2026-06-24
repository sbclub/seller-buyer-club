<?php

namespace App\Policies;

use App\Models\CategoryAttribute;
use App\Models\User;

class CategoryAttributePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('attribute.view');
    }

    public function view(User $user, CategoryAttribute $categoryAttribute): bool
    {
        return $user->can('attribute.view');
    }

    public function create(User $user): bool
    {
        return $user->can('attribute.create');
    }

    public function update(User $user, CategoryAttribute $categoryAttribute): bool
    {
        return $user->can('attribute.update');
    }

    public function delete(User $user, CategoryAttribute $categoryAttribute): bool
    {
        return $user->can('attribute.delete');
    }
}
