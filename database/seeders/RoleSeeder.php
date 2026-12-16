<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => UserRole::ADMIN->value,
                'description' => 'Pemilik Usaha (Owner) & Administrator penuh Gress Collection Kaos & Sablon.',
            ],
            [
                'name' => UserRole::STAFF->value,
                'description' => 'Staf Produksi Workshop yang mengelola antrean produksi, log pengerjaan, QC, dan bahan.',
            ],
            [
                'name' => UserRole::CUSTOMER->value,
                'description' => 'Pelanggan terdaftar yang melakukan pembelian ready stock maupun pengajuan custom order.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
