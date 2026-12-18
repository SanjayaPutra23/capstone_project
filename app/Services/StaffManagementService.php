<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StaffManagementService
{
    public function paginateStaff(string $search = '', int $perPage = 15): LengthAwarePaginator
    {
        $trimmed = trim($search);

        return User::query()
            ->with('role')
            ->withCount(['productionLogs', 'qualityControls'])
            ->whereHas('role', fn ($q) => $q->where('name', UserRole::STAFF->value))
            ->when($trimmed !== '', function ($query) use ($trimmed): void {
                $query->where(function ($sub) use ($trimmed): void {
                    $sub->where('name', 'ilike', '%'.$trimmed.'%')
                        ->orWhere('email', 'ilike', '%'.$trimmed.'%')
                        ->orWhere('phone', 'ilike', '%'.$trimmed.'%');
                });
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Create a new Production Staff account strictly bound to the `staff` role.
     *
     * @param  array<string, mixed>  $data
     */
    public function createStaff(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $staffRole = Role::where('name', UserRole::STAFF->value)->firstOrFail();

            return User::create([
                'role_id' => $staffRole->id,
                'name' => trim((string) $data['name']),
                'email' => strtolower(trim((string) $data['email'])),
                'password' => Hash::make((string) $data['password']),
                'phone' => isset($data['phone']) && trim((string) $data['phone']) !== ''
                    ? trim((string) $data['phone'])
                    : null,
                'address' => isset($data['address']) && trim((string) $data['address']) !== ''
                    ? trim((string) $data['address'])
                    : null,
            ]);
        });
    }

    /**
     * Update an existing Production Staff account and optionally reset password.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateStaff(User $staff, array $data): User
    {
        $staff->loadMissing('role');
        abort_unless($staff->isStaff(), 403, 'Hanya akun Staf Produksi yang dapat diubah pada modul ini.');

        return DB::transaction(function () use ($staff, $data): User {
            $updates = [
                'name' => trim((string) $data['name']),
                'email' => strtolower(trim((string) $data['email'])),
                'phone' => isset($data['phone']) && trim((string) $data['phone']) !== ''
                    ? trim((string) $data['phone'])
                    : null,
                'address' => isset($data['address']) && trim((string) $data['address']) !== ''
                    ? trim((string) $data['address'])
                    : null,
            ];

            if (! empty($data['password'])) {
                $updates['password'] = Hash::make((string) $data['password']);
            }

            $staff->update($updates);

            return $staff->refresh();
        });
    }

    /**
     * Delete a Production Staff account while preventing deletion of non-staff or currently logged-in Admin.
     */
    public function deleteStaff(User $staff, User $actor): void
    {
        $staff->loadMissing('role');

        if ($staff->id === $actor->id || ! $staff->isStaff()) {
            abort(403, 'Akun Admin atau akun non-staf tidak dapat dihapus melalui modul Manajemen Staf.');
        }

        if ($staff->qualityControls()->exists()) {
            throw ValidationException::withMessages([
                'staff' => 'Akun staf ini memiliki riwayat pemeriksaan Quality Control (QC) historis sehingga tidak dapat dihapus permanen.',
            ]);
        }

        DB::transaction(function () use ($staff): void {
            $staff->delete();
        });
    }
}
