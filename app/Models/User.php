<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function customOrders(): HasMany
    {
        return $this->hasMany(CustomOrder::class);
    }

    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class, 'created_by');
    }

    public function productionLogs(): HasMany
    {
        return $this->hasMany(ProductionLog::class, 'updated_by');
    }

    public function qualityControls(): HasMany
    {
        return $this->hasMany(QualityControl::class, 'checked_by');
    }

    public function generatedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'generated_by');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::ADMIN->value);
    }

    public function isStaff(): bool
    {
        return $this->hasRole(UserRole::STAFF->value);
    }

    public function isCustomer(): bool
    {
        return $this->hasRole(UserRole::CUSTOMER->value);
    }

    /**
     * @param  UserRole|string|array<int, UserRole|string>  $roles
     */
    public function hasRole(UserRole|string|array $roles): bool
    {
        $roleName = $this->role?->name;

        if ($roleName === null) {
            return false;
        }

        $currentRole = $roleName instanceof UserRole ? $roleName->value : (string) $roleName;
        $targetRoles = is_array($roles) ? $roles : [$roles];

        foreach ($targetRoles as $target) {
            $expected = $target instanceof UserRole ? $target->value : (string) $target;
            if ($currentRole === $expected) {
                return true;
            }
        }

        return false;
    }

    public function dashboardRouteName(): string
    {
        return match (true) {
            $this->isAdmin() => 'admin.dashboard',
            $this->isStaff() => 'staff.dashboard',
            default => 'customer.dashboard',
        };
    }

    public function initials(): string
    {
        $cleaned = preg_replace('/^(Bapak|Ibu|Sdr\.?|Sdri\.?)\s+/iu', '', trim($this->name)) ?: trim($this->name);
        $parts = preg_split('/\s+/u', $cleaned, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[1], 0, 1));
        }

        return mb_strtoupper(mb_substr($cleaned, 0, 2));
    }
}
