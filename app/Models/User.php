<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\AdminArea;
use App\Traits\HasUuid;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, HasUuid, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'status',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Accounts a buyer profile may be linked to. Staff and supplier accounts are left out,
     * because linking one would give a buyer record privileged access.
     */
    public function scopeEligibleBuyers(Builder $query): Builder
    {
        return $query
            ->whereDoesntHave('buyer')
            ->whereDoesntHave('manufacturer')
            ->whereDoesntHave('permissions')
            ->whereDoesntHave('roles', fn (Builder $role) => $role->where('name', '!=', 'Buyer'));
    }

    /**
     * Where this person belongs after signing in, or when opening a guest-only page.
     */
    public function homeUrl(): string
    {
        if ($adminHome = AdminArea::homeFor($this)) {
            return $adminHome;
        }

        return $this->manufacturer && ! $this->manufacturer->isApproved()
            ? route('manufacturer.pending')
            : route('account');
    }

    public function manufacturer(): HasOne
    {
        return $this->hasOne(Manufacturer::class);
    }

    public function buyer(): HasOne
    {
        return $this->hasOne(Buyer::class);
    }
}
