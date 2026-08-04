<?php

namespace Tests\Unit;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Manufacturer;
use App\Models\User;
use App\Services\Admin\ManufacturerService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManufacturerServiceTest extends TestCase
{
    use RefreshDatabase;

    private ManufacturerService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->service = app(ManufacturerService::class);
    }

    public function test_paginate_filters_by_company_name_and_sorts(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        Manufacturer::create([
            'user_id' => $firstUser->id,
            'company_name' => 'Zulu Industries',
            'company_slug' => 'zulu-industries',
            'contact_person_name' => 'Zulu',
            'phone' => '9111111111',
            'email' => 'zulu@sbc.test',
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
        ]);

        Manufacturer::create([
            'user_id' => $secondUser->id,
            'company_name' => 'Acme Components',
            'company_slug' => 'acme-components',
            'contact_person_name' => 'Acme',
            'phone' => '9222222222',
            'email' => 'acme@sbc.test',
            'approval_status' => ManufacturerApprovalStatus::Approved->value,
        ]);

        $results = $this->service->paginate([
            'company_name' => 'Acme',
            'sort_by' => 'company_name',
            'sort_dir' => 'asc',
        ]);

        $this->assertCount(1, $results);
        $this->assertSame('Acme Components', $results->first()->company_name);
    }

    public function test_update_status_records_verification_history(): void
    {
        $user = User::factory()->create();
        $admin = User::where('email', 'admin@sbc.com')->firstOrFail();
        $this->actingAs($admin);

        $manufacturer = Manufacturer::create([
            'user_id' => $user->id,
            'company_name' => 'Status Workflow Co',
            'company_slug' => 'status-workflow-co',
            'contact_person_name' => 'Status User',
            'phone' => '9333333333',
            'email' => 'status@sbc.test',
            'approval_status' => ManufacturerApprovalStatus::Pending->value,
        ]);

        $this->service->updateStatus(
            $manufacturer,
            ManufacturerApprovalStatus::Rejected->value,
            'Incomplete documentation.',
        );

        $manufacturer->refresh();

        $this->assertSame(ManufacturerApprovalStatus::Rejected, $manufacturer->approval_status);
        $this->assertDatabaseHas('manufacturer_verifications', [
            'manufacturer_id' => $manufacturer->id,
            'action' => 'rejected',
            'remarks' => 'Incomplete documentation.',
            'performed_by' => $admin->id,
        ]);
    }

    public function test_create_generates_a_unique_slug_for_duplicate_company_names(): void
    {
        $firstUser = User::factory()->create(['phone' => '9444444441']);
        $secondUser = User::factory()->create(['phone' => '9444444442']);

        $first = $this->service->create([
            'user_id' => $firstUser->id,
            'company_name' => 'Shared Company Name',
            'contact_person_name' => $firstUser->name,
            'phone' => $firstUser->phone,
            'email' => $firstUser->email,
        ]);

        $second = $this->service->create([
            'user_id' => $secondUser->id,
            'company_name' => 'Shared Company Name',
            'contact_person_name' => $secondUser->name,
            'phone' => $secondUser->phone,
            'email' => $secondUser->email,
        ]);

        $this->assertSame('shared-company-name', $first->company_slug);
        $this->assertSame('shared-company-name-2', $second->company_slug);
    }
}
