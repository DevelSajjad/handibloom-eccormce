<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'address',
        'city',
        'postcode',
        'status',
        'last_login_at',
        'password',
    ];

    /**
     * Finance-y status options for the customers screen.
     */
    public const STATUSES = [
        'active' => 'Active',
        'vip' => 'VIP',
        'blocked' => 'Blocked',
    ];

    public function scopeCustomers(Builder $query): Builder
    {
        // anyone without an admin-side role is a storefront customer
        return $query->whereDoesntHave('roles');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusClass(): string
    {
        return match ($this->status) {
            'vip' => 'gold',
            'blocked' => 'pending',
            default => 'delivered',
        };
    }

    /**
     * Orders this customer placed, matched on email (orders have no user_id).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'email', 'email');
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        return strtoupper(mb_substr($parts[0] ?? 'A', 0, 1).mb_substr($parts[1] ?? '', 0, 1)) ?: 'A';
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? '/storage/'.$this->avatar : null;
    }

    /** One-line address for order summaries and the profile sidebar. */
    public function addressLine(): ?string
    {
        $parts = array_filter([
            trim((string) $this->address),
            trim((string) $this->city),
            trim((string) $this->postcode),
        ]);

        return $parts ? implode(', ', $parts) : null;
    }

    public function hasAddress(): bool
    {
        return trim((string) $this->address) !== '';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
