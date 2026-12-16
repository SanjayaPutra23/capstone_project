<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\CatalogAndInventorySeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RoleSeeder::class,
            UserSeeder::class,
            CatalogAndInventorySeeder::class,
        ]);
    }

    public function test_customer_registration_assigns_customer_role_hashes_password_and_redirects(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Rina Permata',
            'email' => 'rina@pelanggan.id',
            'phone' => '081322334455',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();

        $user = User::with('role', 'cart')->where('email', 'rina@pelanggan.id')->firstOrFail();
        $this->assertTrue($user->isCustomer());
        $this->assertSame(UserRole::CUSTOMER, $user->role->name);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotNull($user->cart);
    }

    public function test_login_redirects_each_role_to_its_designated_dashboard(): void
    {
        // 1. Admin -> /admin/dashboard
        $adminLogin = $this->post(route('login.attempt'), [
            'email' => 'admin@gresscollection.id',
            'password' => 'password123',
        ]);
        $adminLogin->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('home'));

        // 2. Staff -> /staff/dashboard
        $staffLogin = $this->post(route('login.attempt'), [
            'email' => 'staff@gresscollection.id',
            'password' => 'password123',
        ]);
        $staffLogin->assertRedirect(route('staff.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('home'));

        // 3. Customer -> /customer/dashboard
        $customerLogin = $this->post(route('login.attempt'), [
            'email' => 'pelanggan@gresscollection.id',
            'password' => 'password123',
        ]);
        $customerLogin->assertRedirect(route('customer.dashboard'));
    }

    public function test_unauthenticated_guests_are_redirected_to_login_on_protected_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.cms.pages.index'))->assertRedirect(route('login'));
        $this->get(route('staff.dashboard'))->assertRedirect(route('login'));
        $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
        $this->get(route('customer.profile'))->assertRedirect(route('login'));
    }

    public function test_rbac_blocks_unauthorized_roles_with_403_forbidden(): void
    {
        $customer = User::where('email', 'pelanggan@gresscollection.id')->firstOrFail();
        $staff = User::where('email', 'staff@gresscollection.id')->firstOrFail();

        // Customer blocked from Admin & Staff areas
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.cms.pages.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('staff.dashboard'))->assertForbidden();

        // Staff blocked from Admin, CMS, & Customer Portal areas
        $this->actingAs($staff)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.cms.pages.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.cms.services.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.cms.portfolios.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('customer.dashboard'))->assertForbidden();

        // Staff allowed on their own dashboard with zero financial exposure
        $staffResponse = $this->actingAs($staff)->get(route('staff.dashboard'));
        $staffResponse->assertOk();
        $staffResponse->assertSee('Ruang Kerja Produksi Workshop');
        $staffResponse->assertDontSee('Laporan Bisnis');
        $staffResponse->assertDontSee('Biaya Produksi');
    }

    public function test_customer_can_update_profile_and_password(): void
    {
        $customer = User::where('email', 'pelanggan@gresscollection.id')->firstOrFail();

        $profileUpdate = $this->actingAs($customer)->put(route('customer.profile.update'), [
            'name' => 'Pelanggan Cirebon Update',
            'phone' => '081299887766',
            'address' => 'Jl. Kartini No. 12, Kejaksan, Kota Cirebon',
        ]);

        $profileUpdate->assertRedirect(route('customer.profile'));
        $profileUpdate->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Pelanggan Cirebon Update',
            'phone' => '081299887766',
            'address' => 'Jl. Kartini No. 12, Kejaksan, Kota Cirebon',
        ]);

        $passwordUpdate = $this->actingAs($customer)->put(route('customer.profile.password'), [
            'current_password' => 'password123',
            'password' => 'sandibaru456',
            'password_confirmation' => 'sandibaru456',
        ]);

        $passwordUpdate->assertRedirect(route('customer.profile'));
        $this->assertTrue(Hash::check('sandibaru456', $customer->fresh()->password));
    }
}
