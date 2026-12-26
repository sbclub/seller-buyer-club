<?php

namespace App\Services\Admin;

use App\Enums\BuyerStatus;
use App\Models\Buyer;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class BuyerService
{
    public function __construct(private readonly AccountInvitationService $invitations) {}

    private const SORTABLE_COLUMNS = [
        'company_name',
        'status',
        'created_at',
    ];

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Buyer::query()
            ->with(['user', 'primaryContact', 'billingAddress', 'contacts']);

        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('company_name', 'like', "%{$search}%")
                    ->orWhere('gst_number', 'like', "%{$search}%")
                    ->orWhere('pan_number', 'like', "%{$search}%")
                    ->orWhere('business_type', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('contacts', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        if ($companyName = trim((string) ($filters['company_name'] ?? ''))) {
            $query->where('company_name', 'like', "%{$companyName}%");
        }

        if ($status = $filters['status'] ?? null) {
            $query->where('status', $status);
        }

        if ($location = trim((string) ($filters['location'] ?? ''))) {
            $query->whereHas('addresses', function ($q) use ($location) {
                $q->where('city', 'like', "%{$location}%")
                    ->orWhere('state', 'like', "%{$location}%")
                    ->orWhere('country', 'like', "%{$location}%");
            });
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

    /**
     * @return array{total: int, active: int, new_this_month: int, suspended: int}
     */
    public function stats(): array
    {
        return [
            'total' => Buyer::count(),
            'active' => Buyer::where('status', BuyerStatus::Active)->count(),
            'new_this_month' => Buyer::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'suspended' => Buyer::where('status', BuyerStatus::Suspended)->count(),
        ];
    }

    /**
     * Links an eligible account, or creates one and invites the person to set a password.
     */
    public function create(array $data): Buyer
    {
        $invite = ($data['account_mode'] ?? null) === 'invite';

        $buyer = DB::transaction(function () use ($data, $invite) {
            if ($invite) {
                $data['user_id'] = $this->invitations->createUser(
                    name: $data['account_name'],
                    email: $data['account_email'],
                    phone: null,
                    role: 'Buyer',
                )->id;
            }

            $buyer = $this->persist(new Buyer, $data);
            $this->ensureBuyerRole($buyer->user);

            return $buyer;
        });

        if ($invite) {
            $this->invitations->inviteBuyer($buyer);
        }

        return $buyer;
    }

    private function ensureBuyerRole(User $user): void
    {
        if (! $user->hasRole('Buyer')) {
            Role::firstOrCreate(['name' => 'Buyer', 'guard_name' => 'web']);
            $user->assignRole('Buyer');
        }
    }

    public function update(Buyer $buyer, array $data): Buyer
    {
        return $this->persist($buyer, $data);
    }

    public function updateStatus(Buyer $buyer, string $status): Buyer
    {
        $buyer->status = $status;
        $buyer->save();

        return $buyer->refresh();
    }

    public function delete(Buyer $buyer): void
    {
        DB::transaction(fn () => $buyer->delete());
    }

    private function persist(Buyer $buyer, array $data): Buyer
    {
        return DB::transaction(function () use ($buyer, $data) {
            $billingAddress = $data['billing_address'] ?? null;
            $shippingAddress = $data['shipping_address'] ?? null;
            $warehouseAddress = $data['warehouse_address'] ?? null;
            $contacts = $data['contacts'] ?? null;

            unset(
                $data['billing_address'],
                $data['shipping_address'],
                $data['warehouse_address'],
                $data['contacts'],
                $data['account_mode'],
                $data['account_name'],
                $data['account_email'],
            );

            $data['status'] = $data['status'] ?? BuyerStatus::Active->value;

            $buyer->fill($data)->save();

            if ($billingAddress !== null) {
                $this->syncAddress($buyer, 'billing', $billingAddress, true);
            }

            if ($shippingAddress !== null) {
                $this->syncAddress($buyer, 'shipping', $shippingAddress, false);
            }

            if ($warehouseAddress !== null) {
                $this->syncAddress($buyer, 'warehouse', $warehouseAddress, false);
            }

            if ($contacts !== null) {
                $this->syncContacts($buyer, $contacts);
            }

            return $buyer->refresh();
        });
    }

    private function syncAddress(Buyer $buyer, string $type, array $address, bool $isDefault): void
    {
        if ($this->addressIsEmpty($address)) {
            $buyer->addresses()->where('type', $type)->delete();

            return;
        }

        $buyer->addresses()->updateOrCreate(
            ['type' => $type],
            [
                'address_line_1' => $address['address_line_1'],
                'address_line_2' => $address['address_line_2'] ?? null,
                'city' => $address['city'],
                'state' => $address['state'],
                'country' => $address['country'],
                'postal_code' => $address['postal_code'],
                'is_default' => $isDefault,
            ],
        );
    }

    private function addressIsEmpty(array $address): bool
    {
        return blank($address['address_line_1'] ?? null)
            && blank($address['city'] ?? null)
            && blank($address['state'] ?? null);
    }

    private function syncContacts(Buyer $buyer, array $contacts): void
    {
        $buyer->contacts()->delete();

        $hasPrimary = false;

        foreach ($contacts as $contact) {
            if (blank($contact['name'] ?? null) || blank($contact['phone'] ?? null)) {
                continue;
            }

            $isPrimary = filter_var($contact['is_primary'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if ($isPrimary) {
                $hasPrimary = true;
            }

            $buyer->contacts()->create([
                'name' => $contact['name'],
                'designation' => $contact['designation'] ?? null,
                'phone' => $contact['phone'],
                'email' => $contact['email'] ?? null,
                'is_primary' => $isPrimary,
            ]);
        }

        if (! $hasPrimary && $buyer->contacts()->exists()) {
            $buyer->contacts()->oldest()->first()?->update(['is_primary' => true]);
        }
    }
}
