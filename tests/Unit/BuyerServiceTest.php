<?php

namespace Tests\Unit;

use App\Enums\BuyerStatus;
use App\Models\Buyer;
use App\Models\User;
use App\Services\Admin\BuyerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginate_filters_by_company_name(): void
    {
        $service = app(BuyerService::class);

        $userA = User::factory()->create();
        Buyer::create([
            'user_id' => $userA->id,
            'company_name' => 'Unique Alpha Buyers',
            'status' => BuyerStatus::Active->value,
        ]);

        $userB = User::factory()->create();
        Buyer::create([
            'user_id' => $userB->id,
            'company_name' => 'Other Buyers',
            'status' => BuyerStatus::Active->value,
        ]);

        $results = $service->paginate(['search' => 'Unique Alpha']);

        $this->assertTrue($results->contains('company_name', 'Unique Alpha Buyers'));
        $this->assertFalse($results->contains('company_name', 'Other Buyers'));
    }
}
