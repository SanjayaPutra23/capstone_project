<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', UserRole::ADMIN->value)->firstOrFail();
        $staffRole = Role::where('name', UserRole::STAFF->value)->firstOrFail();
        $customerRole = Role::where('name', UserRole::CUSTOMER->value)->firstOrFail();

        $users = [
            [
                'email' => 'admin@gresscollection.id',
                'role_id' => $adminRole->id,
                'name' => 'Bapak Selamet Riyadi',
                'password' => Hash::make('password123'),
                'phone' => '081214700434',
                'address' => 'Jl. Raya Sunan Gunung Jati No. 05 / No. 347/04, Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151',
                'email_verified_at' => now(),
            ],
            [
                'email' => 'staff@gresscollection.id',
                'role_id' => $staffRole->id,
                'name' => 'Staf Workshop Gress',
                'password' => Hash::make('password123'),
                'phone' => '082127883011',
                'address' => 'Workshop Gress Collection, Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151',
                'email_verified_at' => now(),
            ],
            [
                'email' => 'pelanggan@gresscollection.id',
                'role_id' => $customerRole->id,
                'name' => 'Pelanggan Demo',
                'password' => Hash::make('password123'),
                'phone' => '0898655318',
                'address' => 'Jl. Tuparev No. 88, Kedawung, Kab. Cirebon, Jawa Barat 45153',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
