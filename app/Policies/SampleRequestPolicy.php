<?php

namespace App\Policies;

use App\Models\SampleRequest;
use App\Models\User;

class SampleRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('sample_request.view');
    }

    public function view(User $user, SampleRequest $sampleRequest): bool
    {
        return $user->can('sample_request.view');
    }

    public function update(User $user, SampleRequest $sampleRequest): bool
    {
        return $user->can('sample_request.update');
    }
}
