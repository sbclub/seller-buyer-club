<?php

namespace App\Services\Admin;

use App\Enums\ManufacturerApprovalStatus;
use App\Enums\ManufacturerDocumentType;
use App\Enums\UserStatus;
use App\Models\Manufacturer;
use App\Models\ManufacturerAddress;
use App\Models\ManufacturerDocument;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class ManufacturerService
{
  private const SORTABLE_COLUMNS = [
      'company_name',
      'contact_person_name',
      'approval_status',
      'created_at',
  ];

  public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
  {
      $query = Manufacturer::query()
          ->with('user')
          ->with('documents')
          ->withCount('products');

      if ($search = trim((string) ($filters['search'] ?? ''))) {
          $query->where(function ($builder) use ($search) {
              $builder->where('company_name', 'like', "%{$search}%")
                  ->orWhere('brand_name', 'like', "%{$search}%")
                  ->orWhere('contact_person_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('gst_number', 'like', "%{$search}%")
                  ->orWhere('pan_number', 'like', "%{$search}%");
          });
      }

      if ($companyName = trim((string) ($filters['company_name'] ?? ''))) {
          $query->where('company_name', 'like', "%{$companyName}%");
      }

      if ($status = $filters['approval_status'] ?? null) {
          $query->where('approval_status', $status);
      }

      if (($filters['queue'] ?? null) === 'review') {
          $query->awaitingReview();
      }

      if ($batchId = $filters['import_batch_id'] ?? null) {
          $query->where('import_batch_id', $batchId);
      }

      if ($createdFrom = $filters['created_from'] ?? null) {
          $query->whereDate('created_at', '>=', $createdFrom);
      }

      if ($createdTo = $filters['created_to'] ?? null) {
          $query->whereDate('created_at', '<=', $createdTo);
      }

      $sortBy = $filters['sort_by'] ?? 'created_at';
      $sortDir = strtolower((string) ($filters['sort_dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

      if (! in_array($sortBy, self::SORTABLE_COLUMNS, true)) {
          $sortBy = 'created_at';
      }

      return $query
          ->orderBy($sortBy, $sortDir)
          ->paginate($perPage)
          ->withQueryString();
  }

  public function create(array $data): Manufacturer
  {
      return DB::transaction(function () use ($data) {
          // A draft is private intake: no login is created until an invitation is requested.
          if (($data['approval_status'] ?? null) === ManufacturerApprovalStatus::Draft->value) {
              return $this->persist(new Manufacturer, $data);
          }

          $createdAccount = false;

          if (blank($data['user_id'] ?? null)) {
              Role::firstOrCreate(['name' => 'Manufacturer', 'guard_name' => 'web']);

              $user = \App\Models\User::query()->create([
                  'name' => $data['contact_person_name'],
                  'email' => $data['email'],
                  'phone' => $data['phone'],
                  'password' => $data['password'],
                  'status' => $this->userStatusForApproval($data['approval_status'] ?? ManufacturerApprovalStatus::Pending->value),
                  'email_verified_at' => now(),
              ]);
              $user->assignRole('Manufacturer');

              $data['user_id'] = $user->id;
              $createdAccount = true;
          } else {
              $user = \App\Models\User::query()->findOrFail($data['user_id']);
              Role::firstOrCreate(['name' => 'Manufacturer', 'guard_name' => 'web']);
              $user->assignRole('Manufacturer');
          }

          if ($createdAccount || ($data['manage_user_account'] ?? false)) {
              $this->syncUserAccount($user, $data);
          }

          return $this->persist(new Manufacturer, $data);
      });
  }

  public function update(Manufacturer $manufacturer, array $data): Manufacturer
  {
      return DB::transaction(function () use ($manufacturer, $data) {
          if (($data['manage_user_account'] ?? false) && $manufacturer->user) {
              $this->syncUserAccount($manufacturer->user, $data);
          }

          return $this->persist($manufacturer, $data);
      });
  }

  /**
   * Verification details still missing, keyed by form field. A supplier needs all of them
   * before leaving the private draft stage and before being approved.
   *
   * @return array<string, string>
   */
  public function missingVerificationFields(Manufacturer $manufacturer): array
  {
      $required = [
          'contact_person_name' => 'contact person',
          'phone' => 'phone number',
          'email' => 'business email',
          'business_type' => 'business type',
          'gst_number' => 'GST number',
          'pan_number' => 'PAN number',
          'aadhar_number' => 'Aadhar card number',
          'established_year' => 'established year',
          'employee_count' => 'number of employees',
          'nature_of_products' => 'nature of products',
          'manufacturing_location' => 'manufacturing location',
      ];

      $missing = array_filter($required, fn (string $field) => blank($manufacturer->{$field}), ARRAY_FILTER_USE_KEY);

      if (blank($manufacturer->brand_name) && ! $manufacturer->is_unbranded) {
          $missing['brand_name'] = 'brand name, or the Unbranded option';
      }

      if ($manufacturer->is_product_customizable === null) {
          $missing['is_product_customizable'] = 'whether products are customizable';
      }

      if ($manufacturer->selling_on_other_platforms === null) {
          $missing['selling_on_other_platforms'] = 'whether they sell on other platforms';
      }

      $address = $manufacturer->registeredAddress()->first();

      foreach (['address_line_1' => 'line 1', 'city' => 'city', 'state' => 'state', 'postal_code' => 'postal code'] as $field => $label) {
          if (blank($address?->{$field})) {
              $missing["registered_address.{$field}"] = "registered address {$label}";
          }
      }

      return $missing;
  }

  private function assertReadyFor(Manufacturer $manufacturer, ?string $previousStatus, string $newStatus): void
  {
      $leavesDraft = $previousStatus === ManufacturerApprovalStatus::Draft->value
          && in_array($newStatus, [ManufacturerApprovalStatus::Pending->value, ManufacturerApprovalStatus::UnderReview->value], true);

      // Lifting a suspension restores an approval that was already checked. A draft that was
      // suspended before anybody approved it has no such approval.
      $wasApproved = $previousStatus === ManufacturerApprovalStatus::Approved->value
          || ($previousStatus === ManufacturerApprovalStatus::Suspended->value
              && $manufacturer->verifications()->where('action', 'approved')->exists());
      $isNewApproval = $newStatus === ManufacturerApprovalStatus::Approved->value && ! $wasApproved;

      if (! $leavesDraft && ! $isNewApproval) {
          return;
      }

      $missing = $this->missingVerificationFields($manufacturer);

      if ($missing !== []) {
          $goal = $isNewApproval ? 'approved' : 'sent for review';

          throw ValidationException::withMessages([
              'approval_status' => "This supplier cannot be {$goal} yet. Still missing: ".implode(', ', $missing).'.',
          ]);
      }
  }

  public function updateStatus(Manufacturer $manufacturer, string $status, ?string $remarks = null): Manufacturer
  {
      return DB::transaction(function () use ($manufacturer, $status, $remarks) {
          $previousStatus = $manufacturer->approval_status instanceof ManufacturerApprovalStatus
              ? $manufacturer->approval_status->value
              : (string) $manufacturer->approval_status;

          $this->assertReadyFor($manufacturer, $previousStatus, $status);

          $manufacturer->approval_status = $status;

          if ($status === ManufacturerApprovalStatus::Approved->value) {
              $manufacturer->approved_at = now();
              $manufacturer->approved_by = Auth::id();
              $manufacturer->rejection_reason = null;
          }

          if ($status === ManufacturerApprovalStatus::Rejected->value) {
              $manufacturer->rejection_reason = $remarks;
          }

          $manufacturer->save();

          if ($manufacturer->user) {
              $manufacturer->user->update([
                  'status' => $this->userStatusForApproval($status),
              ]);
          }

          $this->recordStatusChange($manufacturer, $previousStatus, $status, $remarks);

          return $manufacturer->refresh();
      });
  }

  public function delete(Manufacturer $manufacturer): void
  {
      DB::transaction(fn () => $manufacturer->delete());
  }

  private function persist(Manufacturer $manufacturer, array $data): Manufacturer
  {
      return DB::transaction(function () use ($manufacturer, $data) {
          $registeredAddress = $data['registered_address'] ?? null;
          $operatingAddress = $data['operating_address'] ?? null;
          $factoryAddress = $data['factory_address'] ?? null;
          $socialLinks = $data['social_links'] ?? null;
          $documents = $data['documents'] ?? null;
          $statusRemarks = $data['status_remarks'] ?? null;

          unset(
              $data['registered_address'],
              $data['operating_address'],
              $data['factory_address'],
              $data['save_as_draft'],
              $data['social_links'],
              $data['documents'],
              $data['status_remarks'],
              $data['manage_user_account'],
              $data['password'],
              $data['password_confirmation'],
          );

          // Only touch a logo column when a new file was uploaded; an empty file
          // input must not wipe the logo that is already saved.
          foreach (['company_logo' => 'manufacturers/logos', 'brand_logo' => 'manufacturers/brand-logos'] as $field => $directory) {
              if (($data[$field] ?? null) instanceof UploadedFile) {
                  $data[$field] = $data[$field]->store($directory, 'public')
                      ?: throw new \RuntimeException("Unable to store the uploaded {$field}.");
              } else {
                  unset($data[$field]);
              }
          }

          $previousStatus = $manufacturer->exists
              ? ($manufacturer->approval_status instanceof ManufacturerApprovalStatus
                  ? $manufacturer->approval_status->value
                  : (string) $manufacturer->approval_status)
              : null;

          if (blank($data['company_slug'] ?? null)) {
              $data['company_slug'] = $this->resolveUniqueSlug(
                  $data['company_name'],
                  $manufacturer->exists ? $manufacturer->id : null,
              );
          }
          $newStatus = $data['approval_status'] ?? $previousStatus ?? ManufacturerApprovalStatus::Pending->value;

          if ($data['is_unbranded'] ?? false) {
              $data['brand_name'] = null;
          }

          if ($newStatus === ManufacturerApprovalStatus::Approved->value && $previousStatus !== ManufacturerApprovalStatus::Approved->value) {
              $data['approved_at'] = now();
              $data['approved_by'] = Auth::id();
          }

          $manufacturer->fill($data)->save();

          if ($registeredAddress !== null) {
              $this->syncAddress($manufacturer, 'registered', $registeredAddress);
          }

          if ($operatingAddress !== null) {
              $this->syncAddress($manufacturer, 'operating', $operatingAddress);
          }

          if ($factoryAddress !== null) {
              $this->syncAddress($manufacturer, 'factory', $factoryAddress);
          }

          if ($socialLinks !== null) {
              $this->syncSocialLinks($manufacturer, $socialLinks);
          }

          if ($documents !== null) {
              $this->syncDocuments($manufacturer, $documents);
          }

          $this->assertReadyFor($manufacturer, $previousStatus, $newStatus);

          if (! $manufacturer->wasRecentlyCreated && $previousStatus !== null && $previousStatus !== $newStatus) {
              $this->recordStatusChange($manufacturer, $previousStatus, $newStatus, $statusRemarks);
          } elseif ($manufacturer->wasRecentlyCreated) {
              $this->recordStatusChange($manufacturer, null, $newStatus, $statusRemarks ?? 'Manufacturer profile created.');
          }

          return $manufacturer->refresh();
      });
  }

  private function syncUserAccount(\App\Models\User $user, array $data): void
  {
      $account = [
          'name' => $data['contact_person_name'],
          'email' => $data['email'],
          'phone' => $data['phone'],
      ];

      if (filled($data['password'] ?? null)) {
          $account['password'] = Hash::make($data['password']);
      }

      if (isset($data['approval_status'])) {
          $account['status'] = $this->userStatusForApproval($data['approval_status']);
      }

      $user->update($account);
  }

  private function resolveUniqueSlug(string $companyName, ?string $ignoreManufacturerId = null): string
  {
      $base = Str::slug($companyName) ?: 'manufacturer';
      $slug = $base;
      $suffix = 2;

      while (Manufacturer::withTrashed()
          ->where('company_slug', $slug)
          ->when($ignoreManufacturerId, fn ($query) => $query->whereKeyNot($ignoreManufacturerId))
          ->exists()) {
          $slug = "{$base}-{$suffix}";
          $suffix++;
      }

      return $slug;
  }

  private function userStatusForApproval(string|ManufacturerApprovalStatus $status): string
  {
      $value = $status instanceof ManufacturerApprovalStatus ? $status->value : $status;

      return match ($value) {
          ManufacturerApprovalStatus::Approved->value => UserStatus::ACTIVE->value,
          ManufacturerApprovalStatus::Rejected->value => UserStatus::REJECTED->value,
          ManufacturerApprovalStatus::Suspended->value => UserStatus::SUSPENDED->value,
          default => UserStatus::PENDING->value,
      };
  }

  private function syncAddress(Manufacturer $manufacturer, string $type, array $address): void
  {
      if ($this->addressIsEmpty($address)) {
          $manufacturer->addresses()->where('type', $type)->delete();

          return;
      }

      $manufacturer->addresses()->updateOrCreate(
          ['type' => $type],
          [
              'address_line_1' => $address['address_line_1'] ?? null,
              'address_line_2' => $address['address_line_2'] ?? null,
              'city' => $address['city'] ?? null,
              'state' => $address['state'] ?? null,
              'country' => $address['country'] ?? null,
              'postal_code' => $address['postal_code'] ?? null,
              'is_default' => $type === 'registered',
          ],
      );
  }

  private function addressIsEmpty(array $address): bool
  {
      // The country is prefilled on the form, so on its own it does not make an address.
      return collect($address)->except('country')->every(fn ($value) => blank($value));
  }

  private function syncSocialLinks(Manufacturer $manufacturer, array $links): void
  {
      $manufacturer->socialLinks()->delete();

      foreach ($links as $link) {
          if (blank($link['platform'] ?? null) || blank($link['url'] ?? null)) {
              continue;
          }

          $manufacturer->socialLinks()->create([
              'platform' => $link['platform'],
              'url' => $link['url'],
          ]);
      }
  }

  private function syncDocuments(Manufacturer $manufacturer, array $documents): void
  {
      foreach (ManufacturerDocumentType::singleUploadTypes() as $type) {
          $file = $documents[$type] ?? null;

          if (! $file instanceof UploadedFile) {
              continue;
          }

          $manufacturer->documents()
              ->where('document_type', $type)
              ->get()
              ->each(fn (ManufacturerDocument $document) => $this->deleteDocumentFile($document));

          $manufacturer->documents()->where('document_type', $type)->delete();

          $this->storeDocument($manufacturer, $type, $file);
      }

      $factoryImages = Arr::wrap($documents['factory_image'] ?? []);

      foreach ($factoryImages as $file) {
          if ($file instanceof UploadedFile) {
              $this->storeDocument($manufacturer, ManufacturerDocumentType::FactoryImage->value, $file);
          }
      }
  }

  private function storeDocument(Manufacturer $manufacturer, string $type, UploadedFile $file): void
  {
      $disk = ManufacturerDocument::diskFor($type);

      $manufacturer->documents()->create([
          'document_type' => $type,
          'document_number' => in_array($type, [
              ManufacturerDocumentType::GstCertificate->value,
              ManufacturerDocumentType::PanCard->value,
          ], true)
              ? ($type === ManufacturerDocumentType::GstCertificate->value
                  ? $manufacturer->gst_number
                  : $manufacturer->pan_number)
              : null,
          'disk' => $disk,
          'file_path' => $file->store("manufacturers/documents/{$manufacturer->id}", $disk)
              ?: throw new \RuntimeException("Unable to store the uploaded {$type}."),
          'original_file_name' => $file->getClientOriginalName(),
          'mime_type' => $file->getMimeType(),
          'file_size' => $file->getSize(),
          'verification_status' => 'pending',
      ]);
  }

  private function deleteDocumentFile(ManufacturerDocument $document): void
  {
      if ($document->file_path && Storage::disk($document->disk)->exists($document->file_path)) {
          Storage::disk($document->disk)->delete($document->file_path);
      }
  }

  private function recordStatusChange(
      Manufacturer $manufacturer,
      ?string $previousStatus,
      string $newStatus,
      ?string $remarks = null,
  ): void {
      if ($previousStatus === $newStatus || $newStatus === ManufacturerApprovalStatus::Draft->value) {
          return;
      }

      $action = match ($newStatus) {
          ManufacturerApprovalStatus::UnderReview->value => 'under_review',
          ManufacturerApprovalStatus::Approved->value => 'approved',
          ManufacturerApprovalStatus::Rejected->value => 'rejected',
          ManufacturerApprovalStatus::Suspended->value => 'suspended',
          default => $previousStatus === null ? 'submitted' : 'submitted',
      };

      if ($previousStatus === ManufacturerApprovalStatus::Suspended->value
          && $newStatus === ManufacturerApprovalStatus::Approved->value) {
          $action = 'reactivated';
      }

      $manufacturer->verifications()->create([
          'action' => $action,
          'remarks' => $remarks,
          'performed_by' => Auth::id() ?? $manufacturer->user_id,
      ]);
  }
}
