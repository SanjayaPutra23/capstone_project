<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Cart;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Register a new customer account inside a database transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function registerCustomer(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $customerRole = Role::firstOrCreate(
                ['name' => UserRole::CUSTOMER->value],
                ['description' => 'Pelanggan terdaftar yang melakukan pembelian ready stock maupun pengajuan custom order.']
            );

            $user = User::create([
                'role_id' => $customerRole->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'password' => Hash::make((string) $data['password']),
            ]);

            Cart::firstOrCreate(['user_id' => $user->id]);

            return $user->load('role');
        });
    }

    /**
     * Update authenticated user's profile details.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(User $user, array $data): User
    {
        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);

        return $user->refresh();
    }

    /**
     * Update authenticated user's password securely.
     */
    public function updatePassword(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }
}
