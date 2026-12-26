<?php

namespace App\Services\Admin;

use App\Enums\BusinessType;
use App\Enums\ManufacturerApprovalStatus;
use App\Models\Manufacturer;
use App\Models\ManufacturerImportBatch;
use App\Models\User;
use App\Rules\PhoneNumber;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Imports suppliers from a spreadsheet as private drafts, in three separate steps:
 * preview (nothing saved but the file's rows), import, and roll back by batch.
 */
class ManufacturerImportService
{
    public const SHEET = 'Manufacturers';

    /** Importable fields and the column headings recognised for each. */
    public const FIELDS = [
        'company_name' => ['Company name', ['company', 'company name', 'business name', 'firm name', 'manufacturer', 'manufacturer name', 'name of company', 'name of firm', 'supplier', 'supplier name']],
        'brand_name' => ['Brand name', ['brand', 'brand name', 'brand names']],
        'owner_name' => ['Owner name', ['owner', 'owner name', 'name of owner', 'proprietor', 'proprietor name', 'director']],
        'contact_person_name' => ['Contact person', ['contact', 'contact person', 'contact name', 'contact person name', 'name of contact person']],
        'contact_person_designation' => ['Contact designation', ['designation', 'contact designation', 'contact person designation']],
        'phone' => ['Phone', ['phone', 'phone no', 'phone number', 'mobile', 'mobile no', 'mobile number', 'contact no', 'contact number']],
        'alternate_phone' => ['Alternate phone', ['alternate phone', 'alternate number', 'alternate mobile', 'alternate contact number', 'phone 2', 'other phone']],
        'whatsapp_number' => ['WhatsApp number', ['whatsapp', 'whatsapp no', 'whatsapp number']],
        'email' => ['Email', ['email', 'e mail', 'email id', 'email address', 'business email']],
        'website' => ['Website', ['website', 'web site', 'url']],
        'business_type' => ['Business type', ['business type', 'type of business', 'firm type', 'company type', 'constitution', 'type of firm']],
        'nature_of_products' => ['Products', ['products', 'nature of products', 'product', 'product range', 'products manufactured', 'items', 'product category']],
        'business_description' => ['Description', ['description', 'about', 'business description', 'company description']],
        'manufacturing_location' => ['Manufacturing location', ['manufacturing location', 'location', 'location of manufacturing']],
        'established_year' => ['Established year', ['year', 'established', 'established year', 'year of establishment', 'year established']],
        'employee_count' => ['Employees', ['employees', 'employee count', 'headcount', 'no of employees', 'number of employees', 'staff']],
        'is_product_customizable' => ['Customizable (yes/no)', ['customization', 'customisation', 'customizable', 'customisable', 'product customizable', 'product customization']],
        'selling_on_other_platforms' => ['Sells on other platforms (yes/no)', ['selling on other platforms', 'other platforms', 'online selling']],
        'operating_address.address_line_1' => ['Operating address', ['address', 'operating address', 'office address', 'business address', 'operational address']],
        'operating_address.city' => ['Operating city', ['city', 'operating city', 'office city']],
        'operating_address.state' => ['Operating state', ['state', 'operating state', 'office state']],
        'operating_address.postal_code' => ['Operating PIN', ['pin', 'pin code', 'pincode', 'postal code', 'zip', 'operating pin', 'operating pin code', 'operating pincode']],
        'factory_address.address_line_1' => ['Factory address', ['factory address', 'factory', 'works address', 'unit address', 'manufacturing address']],
        'factory_address.city' => ['Factory city', ['factory city']],
        'factory_address.state' => ['Factory state', ['factory state']],
        'factory_address.postal_code' => ['Factory PIN', ['factory pin', 'factory pin code', 'factory pincode', 'factory postal code']],
        'registered_address.address_line_1' => ['Registered address', ['registered address', 'registered office']],
        'registered_address.city' => ['Registered city', ['registered city']],
        'registered_address.state' => ['Registered state', ['registered state']],
        'registered_address.postal_code' => ['Registered PIN', ['registered pin', 'registered pin code', 'registered pincode']],
    ];

    /** Identity numbers, documents and passwords are collected on the supplier's own record instead. */
    private const NEVER_IMPORTED = '/pass ?word|\bgst|\bpan\b|aadh?aa?r|\bkyc\b|bank|account n|ifsc|cheque|certificate|\botp\b/';

    private const BUSINESS_TYPE_ALIASES = [
        'sole proprietorship' => 'solo_proprietorship',
        'sole proprietor' => 'solo_proprietorship',
        'proprietorship' => 'solo_proprietorship',
        'partnership' => 'partnership',
        'partnership firm' => 'partnership',
        'private limited' => 'private_limited',
        'pvt ltd' => 'private_limited',
        'private limited company' => 'private_limited',
        'llp' => 'llp',
        'limited liability partnership' => 'llp',
        'opc' => 'opc',
        'one person company' => 'opc',
        'public company' => 'public_company',
        'public limited' => 'public_company',
    ];

    public function __construct(
        private readonly SpreadsheetReader $reader,
        private readonly ManufacturerService $manufacturers,
    ) {}

    public function preview(UploadedFile $file, ?int $userId): ManufacturerImportBatch
    {
        try {
            $sheet = $this->reader->read(
                $file->getRealPath(),
                $file->getClientOriginalExtension(),
                self::SHEET,
                (int) config('sbc.imports.max_rows'),
            );
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['file' => $exception->getMessage()]);
        }

        if (count($sheet['rows']) < 2) {
            throw ValidationException::withMessages(['file' => 'The file needs a heading row and at least one supplier row.']);
        }

        $headingRow = array_key_first($sheet['rows']);
        $headings = $sheet['rows'][$headingRow];
        $blocked = array_keys(array_filter($headings, fn (string $heading) => $this->isBlocked($heading)));

        // Blocked columns are dropped here, so their contents are never stored anywhere.
        $rows = collect($sheet['rows'])->except($headingRow)
            ->map(fn (array $cells) => Arr::except($cells, $blocked))
            ->all();

        $mapping = $this->guessMapping($headings);

        if (! in_array('company_name', $mapping, true)) {
            throw ValidationException::withMessages([
                'file' => 'No company name column was found. Name one heading "Company name" and upload the file again.',
            ]);
        }

        return ManufacturerImportBatch::create([
            'file_name' => Str::limit($file->getClientOriginalName(), 200, ''),
            'file_hash' => hash_file('sha256', $file->getRealPath()),
            'sheet_name' => $sheet['sheet'],
            'status' => ManufacturerImportBatch::PREVIEW,
            'mapping' => ['headings' => $headings, 'columns' => $mapping, 'blocked' => $blocked],
            'rows' => $rows,
            'created_by' => $userId,
        ]);
    }

    /**
     * @param  array<int|string, string|null>  $columns  field chosen for each column index
     */
    public function remap(ManufacturerImportBatch $batch, array $columns): void
    {
        $this->assertStatus($batch, ManufacturerImportBatch::PREVIEW);

        $mapping = $batch->mapping;
        $chosen = collect($columns)
            ->filter(fn ($field, $index) => isset(self::FIELDS[$field])
                && isset($mapping['headings'][$index])
                && ! in_array((int) $index, $mapping['blocked'], true))
            ->all();

        $repeated = collect($chosen)->duplicates()->first();

        if ($repeated) {
            throw ValidationException::withMessages([
                'columns' => 'Two columns are mapped to "'.self::FIELDS[$repeated][0].'". Choose one of them.',
            ]);
        }

        if (! in_array('company_name', $chosen, true)) {
            throw ValidationException::withMessages(['columns' => 'Map one column to "Company name".']);
        }

        $mapping['columns'] = $chosen;
        $batch->update(['mapping' => $mapping]);
    }

    /**
     * Checks every row against the rules, the rest of the file and the suppliers saved so far.
     *
     * @return list<array{row: int, status: string, values: array<string, string>, errors: list<string>, notes: list<string>, duplicate_of: ?array{id: ?string, label: string}, needs_confirmation: bool}>
     */
    public function analyse(ManufacturerImportBatch $batch): array
    {
        $known = $this->knownSuppliers();
        $analysed = [];

        foreach ($batch->rows as $number => $cells) {
            $row = $this->analyseRow((int) $number, $cells, $batch->mapping);
            $keys = $this->identityKeys($row['values']);
            $match = collect($keys)->map(fn (string $label, string $key) => isset($known[$key]) ? ['label' => $label, ...$known[$key]] : null)->filter()->first();

            if ($match) {
                $row['status'] = 'duplicate';
                $row['duplicate_of'] = ['id' => $match['id'], 'label' => "Same {$match['label']} as {$match['name']}"];
            } elseif ($row['errors'] !== []) {
                $row['status'] = 'error';
            }

            if ($row['status'] === 'ready') {
                foreach (array_keys($keys) as $key) {
                    $known[$key] = ['id' => null, 'name' => "row {$number} of this file"];
                }
            }

            $analysed[] = $row;
        }

        return $analysed;
    }

    public function import(ManufacturerImportBatch $batch, bool $soloIsSoleProprietorship): ManufacturerImportBatch
    {
        return DB::transaction(function () use ($batch, $soloIsSoleProprietorship) {
            $batch = ManufacturerImportBatch::query()->lockForUpdate()->findOrFail($batch->id);
            $this->assertStatus($batch, ManufacturerImportBatch::PREVIEW);

            $results = [];

            foreach ($this->analyse($batch) as $row) {
                $result = ['row' => $row['row'], 'company' => $row['values']['company_name'] ?? '—'];

                if ($row['status'] !== 'ready') {
                    $results[] = [
                        ...$result,
                        'outcome' => 'skipped',
                        'id' => $row['duplicate_of']['id'] ?? null,
                        'reason' => $row['duplicate_of']['label'] ?? implode(' ', $row['errors']),
                    ];

                    continue;
                }

                $manufacturer = $this->manufacturers->create($this->payload($row, $batch, $soloIsSoleProprietorship));
                $results[] = [...$result, 'outcome' => 'created', 'id' => $manufacturer->id, 'reason' => null];
            }

            $created = collect($results)->where('outcome', 'created')->count();

            $batch->update([
                'status' => ManufacturerImportBatch::IMPORTED,
                'results' => $results,
                // The rows have become drafts; the raw copy is not kept.
                'rows' => null,
                'created_count' => $created,
                'skipped_count' => count($results) - $created,
                'imported_at' => now(),
            ]);

            return $batch;
        });
    }

    /**
     * Removes only drafts this batch created and nobody has worked on since.
     *
     * @return array{removed: int, kept: int}
     */
    public function rollBack(ManufacturerImportBatch $batch): array
    {
        return DB::transaction(function () use ($batch) {
            $batch = ManufacturerImportBatch::query()->lockForUpdate()->findOrFail($batch->id);
            $this->assertStatus($batch, ManufacturerImportBatch::IMPORTED);

            $suppliers = $batch->manufacturers()->withCount('products')->get()->keyBy('id');
            $removed = 0;
            $kept = 0;

            $results = collect($batch->results)->map(function (array $result) use ($suppliers, $batch, &$removed, &$kept) {
                $supplier = $result['outcome'] === 'created' ? $suppliers->get($result['id']) : null;

                if (! $supplier) {
                    return $result;
                }

                $reason = match (true) {
                    ! $supplier->isDraft() => 'Kept: already sent for review',
                    $supplier->user_id !== null => 'Kept: an account was created for this supplier',
                    $supplier->products_count > 0 => 'Kept: products are linked to this supplier',
                    $supplier->updated_at->greaterThan($batch->imported_at) => 'Kept: edited after the import',
                    default => null,
                };

                if ($reason) {
                    $kept++;

                    return [...$result, 'outcome' => 'kept', 'reason' => $reason];
                }

                $supplier->delete();
                $removed++;

                return [...$result, 'outcome' => 'removed', 'reason' => 'Removed by roll back'];
            })->all();

            $batch->update([
                'status' => ManufacturerImportBatch::ROLLED_BACK,
                'results' => $results,
                'rolled_back_at' => now(),
            ]);

            return ['removed' => $removed, 'kept' => $kept];
        });
    }

    /**
     * @param  array<int, string>  $cells
     * @param  array{headings: list<string>, columns: array<int|string, string>, blocked: list<int>}  $mapping
     */
    private function analyseRow(int $number, array $cells, array $mapping): array
    {
        $values = [];
        $errors = [];
        $notes = [];
        $needsConfirmation = false;

        foreach ($mapping['columns'] as $index => $field) {
            $value = ltrim((string) ($cells[$index] ?? ''), "'");

            // Dashes and "N/A" mean the sheet has no value, so none is stored.
            if ($value !== '' && ! preg_match('#^(-+|n/?a|nil|none|not available)$#i', $value)) {
                $values[$field] = $value;
            }
        }

        if (! isset($values['company_name'])) {
            $errors[] = 'Company name is missing.';
        }

        foreach (['phone' => 'Phone', 'alternate_phone' => 'Alternate phone', 'whatsapp_number' => 'WhatsApp number'] as $field => $label) {
            if (! isset($values[$field])) {
                continue;
            }

            $values[$field] = PhoneNumber::normalize($values[$field]);

            if (! preg_match('/^\+?[0-9]{10,15}$/', $values[$field])) {
                $errors[] = "{$label} \"{$values[$field]}\" is not one valid number of 10 to 15 digits.";
            } elseif (PhoneNumber::isPlaceholder($values[$field])) {
                $errors[] = "{$label} is a placeholder made of zeroes.";
            }
        }

        if (isset($values['email'])) {
            $values['email'] = Str::lower($values['email']);

            if (! filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email \"{$values['email']}\" is not valid.";
            }
        }

        if (isset($values['website']) && ! preg_match('#^https?://#i', $values['website'])) {
            $values['website'] = 'https://'.$values['website'];
        }

        if (isset($values['established_year']) && ! (preg_match('/^\d{4}$/', $values['established_year']) && $values['established_year'] >= 1800 && $values['established_year'] <= date('Y'))) {
            $errors[] = "Established year \"{$values['established_year']}\" is not a valid year.";
        }

        if (isset($values['employee_count']) && ! preg_match('/^[1-9]\d{0,6}$/', $values['employee_count'])) {
            $errors[] = "Employees \"{$values['employee_count']}\" is not a whole number.";
        }

        foreach (['is_product_customizable' => 'Customizable', 'selling_on_other_platforms' => 'Sells on other platforms'] as $field => $label) {
            if (isset($values[$field]) && $this->yesNo($values[$field]) === null) {
                $notes[] = "{$label}: \"{$values[$field]}\" is not a yes or no. It is kept in the intake notes.";
            }
        }

        if (isset($values['business_type'])) {
            if ($this->isSoloPro($values['business_type'])) {
                $needsConfirmation = true;
                $notes[] = "Business type \"{$values['business_type']}\" needs your confirmation below.";
            } elseif ($this->businessType($values['business_type'], false) === null) {
                $notes[] = "Business type \"{$values['business_type']}\" is not on our list. It is kept in the intake notes.";
            }
        }

        foreach (self::FIELDS as $field => [$label]) {
            if (isset($values[$field]) && mb_strlen($values[$field]) > ($field === 'nature_of_products' ? 2000 : 255) && $field !== 'business_description') {
                $errors[] = "{$label} is too long.";
            }
        }

        return [
            'row' => $number,
            'status' => 'ready',
            'values' => $values,
            'errors' => $errors,
            'notes' => $notes,
            'duplicate_of' => null,
            'needs_confirmation' => $needsConfirmation,
        ];
    }

    private function payload(array $row, ManufacturerImportBatch $batch, bool $soloIsSoleProprietorship): array
    {
        $values = $row['values'];
        $notes = [];
        $payload = Arr::undot(Arr::except($values, ['business_type', 'is_product_customizable', 'selling_on_other_platforms']));

        if ($this->isUnbranded($values['brand_name'] ?? null)) {
            $payload['is_unbranded'] = true;
        }

        if (isset($values['business_type'])) {
            $payload['business_type'] = $this->businessType($values['business_type'], $soloIsSoleProprietorship);

            if ($payload['business_type'] === null) {
                $notes[] = "Business type in the sheet: {$values['business_type']} (to be confirmed)";
            }
        }

        foreach (['is_product_customizable' => 'Customizable', 'selling_on_other_platforms' => 'Sells on other platforms'] as $field => $label) {
            if (isset($values[$field])) {
                $payload[$field] = $this->yesNo($values[$field]);

                if ($payload[$field] === null) {
                    $notes[] = "{$label} in the sheet: {$values[$field]}";
                }
            }
        }

        return [
            ...$payload,
            'approval_status' => ManufacturerApprovalStatus::Draft->value,
            'intake_notes' => $notes === [] ? null : implode("\n", $notes),
            'import_batch_id' => $batch->id,
            'import_row' => $row['row'],
        ];
    }

    /**
     * @return array<string, array{id: ?string, name: string}>
     */
    private function knownSuppliers(): array
    {
        $known = [];

        Manufacturer::query()
            ->select(['id', 'company_name', 'brand_name', 'phone', 'email', 'approval_status'])
            ->oldest()
            ->each(function (Manufacturer $supplier) use (&$known) {
                $values = array_filter($supplier->only(['company_name', 'brand_name', 'phone', 'email']));

                foreach (array_keys($this->identityKeys($values)) as $key) {
                    $known[$key] ??= ['id' => $supplier->id, 'name' => "{$supplier->company_name} ({$supplier->approval_status->label()})"];
                }
            });

        // Sign-in accounts keep their email and phone reserved, even after deletion.
        User::withTrashed()->select(['id', 'email', 'phone'])->each(function (User $user) use (&$known) {
            foreach (array_keys($this->identityKeys(array_filter($user->only(['email', 'phone'])))) as $key) {
                $known[$key] ??= ['id' => null, 'name' => 'an existing sign-in account'];
            }
        });

        return $known;
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, string> key => what matched
     */
    private function identityKeys(array $values): array
    {
        $keys = [];

        if ($company = $this->normalise($values['company_name'] ?? '')) {
            $keys["company:{$company}"] = 'company name';
        }

        $brand = $this->normalise($values['brand_name'] ?? '');
        if ($brand && ! $this->isUnbranded($values['brand_name'])) {
            $keys["brand:{$brand}"] = 'brand';
        }

        if (preg_match('/([0-9]{10})$/', (string) ($values['phone'] ?? ''), $match) && ! PhoneNumber::isPlaceholder($match[1])) {
            $keys["phone:{$match[1]}"] = 'phone number';
        }

        if (filled($values['email'] ?? null)) {
            $keys['email:'.Str::lower($values['email'])] = 'email address';
        }

        return $keys;
    }

    /**
     * @param  list<string>  $headings
     * @return array<int, string>
     */
    private function guessMapping(array $headings): array
    {
        $mapping = [];

        foreach ($headings as $index => $heading) {
            if ($this->isBlocked($heading)) {
                continue;
            }

            $normalised = $this->normalise($heading);

            foreach (self::FIELDS as $field => [, $aliases]) {
                if (in_array($normalised, $aliases, true) && ! in_array($field, $mapping, true)) {
                    $mapping[$index] = $field;
                    break;
                }
            }
        }

        return $mapping;
    }

    private function isBlocked(string $heading): bool
    {
        return (bool) preg_match(self::NEVER_IMPORTED, $this->normalise($heading));
    }

    private function normalise(string $value): string
    {
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', Str::lower($value)));
    }

    private function isSoloPro(string $value): bool
    {
        return in_array($this->normalise($value), ['solo pro', 'solo', 'solo proprietorship', 'solo prop'], true);
    }

    private function isUnbranded(?string $value): bool
    {
        return in_array($this->normalise((string) $value), ['unbranded', 'no brand', 'without brand', 'non branded'], true);
    }

    private function businessType(string $value, bool $soloIsSoleProprietorship): ?string
    {
        if ($this->isSoloPro($value)) {
            return $soloIsSoleProprietorship ? BusinessType::SoloProprietorship->value : null;
        }

        return self::BUSINESS_TYPE_ALIASES[$this->normalise($value)] ?? null;
    }

    private function yesNo(string $value): ?bool
    {
        return match ($this->normalise($value)) {
            'yes', 'y', 'true', '1' => true,
            'no', 'n', 'false', '0' => false,
            default => null,
        };
    }

    private function assertStatus(ManufacturerImportBatch $batch, string $status): void
    {
        if ($batch->status !== $status) {
            throw ValidationException::withMessages([
                'batch' => $status === ManufacturerImportBatch::PREVIEW
                    ? 'This file was already imported. Nothing was added a second time.'
                    : 'Only an imported batch can be rolled back.',
            ]);
        }
    }
}
