<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Models\User;
use App\Services\StaffManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function __construct(
        private readonly StaffManagementService $staffService
    ) {}

    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $staffMembers = $this->staffService->paginateStaff($search, 15);

        return view('admin.staff.index', compact('staffMembers', 'search'));
    }

    public function create(): View
    {
        return view('admin.staff.form', [
            'staff' => new User,
            'isEdit' => false,
        ]);
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $staff = $this->staffService->createStaff($request->validated());

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun Staf Produksi "'.$staff->name.'" berhasil ditambahkan.');
    }

    public function edit(User $staff): View
    {
        $staff->loadMissing('role');
        abort_unless($staff->isStaff(), 403, 'Hanya akun Staf Produksi yang dapat dikelola pada halaman ini.');

        return view('admin.staff.form', [
            'staff' => $staff,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        $updated = $this->staffService->updateStaff($staff, $request->validated());

        return redirect()->route('admin.staff.index')
            ->with('success', 'Data akun Staf Produksi "'.$updated->name.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $name = $staff->name;

        $this->staffService->deleteStaff($staff, $actor);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun Staf Produksi "'.$name.'" berhasil dihapus.');
    }
}
