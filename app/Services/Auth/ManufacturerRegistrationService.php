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
                'brand_name' => $data['brand_name'] ?? null,
                'is_unbranded' => $data['is_unbranded'] ?? false,
                'brand_logo' => $data['brand_logo'] ?? null,
                'contact_person_name' => $data['contact_person_name'],
                'phone' => $data['phone'],
                'alternate_phone' => $data['alternate_phone'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'email' => $data['email'],
                'business_type' => $data['business_type'],
                'gst_number' => $data['gst_number'],
                'pan_number' => $data['pan_number'],
                'aadhar_number' => $data['aadhar_number'],
                'trademark_certificate_number' => $data['trademark_certificate_number'] ?? null,
                'msme_registration_number' => $data['msme_registration_number'] ?? null,
                'is_product_customizable' => $data['is_product_customizable'],
                'nature_of_products' => $data['nature_of_products'],
                'manufacturing_location' => $data['manufacturing_location'],
                'selling_on_other_platforms' => $data['selling_on_other_platforms'],
                'established_year' => $data['established_year'],
                'employee_count' => $data['employee_count'],
                'approval_status' => ManufacturerApprovalStatus::Pending->value,
                'registered_address' => $data['registered_address'],
                'factory_address' => $data['factory_address'] ?? null,
            ];

            return $this->manufacturerService->create($manufacturerPayload);
        });
    }
}
