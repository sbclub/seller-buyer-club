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
          if ($data['manage_user_account'] ?? false) {
              $this->syncUserAccount($manufacturer->user, $data);
          }

          return $this->persist($manufacturer, $data);
      });
  }

  public function updateStatus(Manufacturer $manufacturer, string $status, ?string $remarks = null): Manufacturer
  {
      return DB::transaction(function () use ($manufacturer, $status, $remarks) {
          $previousStatus = $manufacturer->approval_status instanceof ManufacturerApprovalStatus
              ? $manufacturer->approval_status->value
              : (string) $manufacturer->approval_status;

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
          $factoryAddress = $data['factory_address'] ?? null;
          $socialLinks = $data['social_links'] ?? null;
          $documents = $data['documents'] ?? null;
          $statusRemarks = $data['status_remarks'] ?? null;

          unset(
              $data['registered_address'],
              $data['factory_address'],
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
          $newStatus = $data['approval_status'] ?? ManufacturerApprovalStatus::Pending->value;

          if ($newStatus === ManufacturerApprovalStatus::Approved->value && $previousStatus !== ManufacturerApprovalStatus::Approved->value) {
              $data['approved_at'] = now();
              $data['approved_by'] = Auth::id();
          }

          $manufacturer->fill($data)->save();

          if ($registeredAddress !== null) {
              $this->syncAddress($manufacturer, 'registered', $registeredAddress);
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
              'address_line_1' => $address['address_line_1'],
              'address_line_2' => $address['address_line_2'] ?? null,
              'city' => $address['city'],
              'state' => $address['state'],
              'country' => $address['country'],
              'postal_code' => $address['postal_code'],
              'is_default' => $type === 'registered',
          ],
      );
  }

  private function addressIsEmpty(array $address): bool
  {
      return blank($address['address_line_1'] ?? null)
          && blank($address['city'] ?? null)
          && blank($address['state'] ?? null);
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
          'file_path' => $file->store("manufacturers/documents/{$manufacturer->id}", 'public'),
          'original_file_name' => $file->getClientOriginalName(),
          'mime_type' => $file->getMimeType(),
          'file_size' => $file->getSize(),
          'verification_status' => 'pending',
      ]);
  }

  private function deleteDocumentFile(ManufacturerDocument $document): void
  {
      if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
          Storage::disk('public')->delete($document->file_path);
      }
  }

  private function recordStatusChange(
      Manufacturer $manufacturer,
      ?string $previousStatus,
      string $newStatus,
      ?string $remarks = null,
  ): void {
      if ($previousStatus === $newStatus) {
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
