<?php

namespace App\Services\Auth;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\UserStatus;
use App\Models\Manufacturer;
use App\Models\User;
use App\Services\Admin\ManufacturerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ManufacturerRegistrationService
{
    public function __construct(private readonly ManufacturerService $manufacturerService) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function register(array $data): Manufacturer
    {
        return DB::transaction(function () use ($data) {
            Role::firstOrCreate(['name' => 'Manufacturer', 'guard_name' => 'web']);

            $user = User::query()->create([
                'name' => $data['contact_person_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'],
                'status' => UserStatus::PENDING->value,
            ]);

            $user->assignRole('Manufacturer');

            $manufacturerPayload = [
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'contact_person_name' => $data['contact_person_name'],
                'contact_person_designation' => $data['contact_person_designation'] ?? null,
                'phone' => $data['phone'],
                'email' => $data['email'],
                'website' => $data['website'] ?? null,
                'business_type' => $data['business_type'] ?? null,
                'business_description' => $data['business_description'] ?? null,
                'gst_number' => $data['gst_number'] ?? null,
                'pan_number' => $data['pan_number'] ?? null,
                'established_year' => $data['established_year'] ?? null,
                'employee_count' => $data['employee_count'] ?? null,
                'annual_turnover' => $data['annual_turnover'] ?? null,
                'approval_status' => ManufacturerApprovalStatus::Pending->value,
                'registered_address' => $data['registered_address'],
                'factory_address' => $data['factory_address'] ?? null,
                'company_logo' => $data['company_logo'] ?? null,
                'documents' => $data['documents'] ?? [],
            ];

            return $this->manufacturerService->create($manufacturerPayload);
        });
    }
}
