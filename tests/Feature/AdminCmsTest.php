<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PageStatus;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\CompanyProfileSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RoleSeeder::class,
            UserSeeder::class,
            CompanyProfileSeeder::class,
        ]);

        $this->admin = User::where('email', 'admin@gresscollection.id')->firstOrFail();
    }

    public function test_admin_can_create_update_toggle_and_delete_cms_pages_and_changes_reflect_publicly(): void
    {
        // Create new page with auto-generated slug
        $createResponse = $this->actingAs($this->admin)->post(route('admin.cms.pages.store'), [
            'title' => 'Kebijakan Garansi Sablon',
            'slug' => '',
            'content' => 'Garansi penuh perbaikan sablon dan jahitan selama 7 hari setelah barang diterima.',
            'status' => PageStatus::PUBLISHED->value,
        ]);

        $createResponse->assertRedirect(route('admin.cms.pages.index'));
        $page = Page::where('slug', 'kebijakan-garansi-sablon')->firstOrFail();

        // Public page immediately accessible
        $this->get(route('public.page', $page->slug))
            ->assertOk()
            ->assertSee('Kebijakan Garansi Sablon')
            ->assertSee('Garansi penuh perbaikan sablon');

        // Update 'tentang-kami' page and verify public /tentang-kami reflects change
        $aboutPage = Page::where('slug', 'tentang-kami')->firstOrFail();
        $this->actingAs($this->admin)->put(route('admin.cms.pages.update', $aboutPage), [
            'title' => 'Profil Resmi Gress Collection 2026',
            'slug' => 'tentang-kami',
            'content' => 'Konten profil terbaru hasil pembaruan CMS Admin Cirebon.',
            'status' => PageStatus::PUBLISHED->value,
        ])->assertRedirect(route('admin.cms.pages.index'));

        $this->get(route('public.about'))
            ->assertOk()
            ->assertSee('Profil Resmi Gress Collection 2026')
            ->assertSee('Konten profil terbaru hasil pembaruan CMS Admin Cirebon.');

        // Toggle page to draft -> public showPage returns 404
        $this->actingAs($this->admin)
            ->patch(route('admin.cms.pages.toggle-status', $page))
            ->assertRedirect(route('admin.cms.pages.index'));

        $this->assertSame(PageStatus::DRAFT, $page->fresh()->status);
        $this->get(route('public.page', $page->slug))->assertNotFound();

        // Delete page
        $this->actingAs($this->admin)
            ->delete(route('admin.cms.pages.destroy', $page))
            ->assertRedirect(route('admin.cms.pages.index'));

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_admin_can_create_update_and_delete_services_and_changes_reflect_publicly(): void
    {
        $this->actingAs($this->admin)->post(route('admin.cms.services.store'), [
            'name' => 'Sablon Plastisol HD Timbul',
            'description' => 'Sablon bertekstur tiga dimensi tajam khusus kaos distro premium.',
            'icon' => 'layers',
        ])->assertRedirect(route('admin.cms.services.index'));

        $service = Service::where('name', 'Sablon Plastisol HD Timbul')->firstOrFail();

        $this->get(route('public.services'))
            ->assertOk()
            ->assertSee('Sablon Plastisol HD Timbul');

        $this->actingAs($this->admin)->put(route('admin.cms.services.update', $service), [
            'name' => 'Sablon Plastisol HD & Glow in The Dark',
            'description' => 'Sablon efek khusus menyala dalam gelap dan tekstur HD.',
            'icon' => 'sparkles',
        ])->assertRedirect(route('admin.cms.services.index'));

        $this->get(route('public.services'))
            ->assertOk()
            ->assertSee('Sablon Plastisol HD & Glow in The Dark');

        $this->actingAs($this->admin)
            ->delete(route('admin.cms.services.destroy', $service))
            ->assertRedirect(route('admin.cms.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_admin_can_manage_portfolios_with_image_upload_replacement_and_cleanup(): void
    {
        Storage::fake('public');

        $initialImage = UploadedFile::fake()->image('seragam-pdh.jpg', 800, 600);

        $this->actingAs($this->admin)->post(route('admin.cms.portfolios.store'), [
            'title' => 'Seragam PDH Dinas Kabupaten Cirebon (120 Pcs)',
            'category' => 'Seragam & Bordir Komputer',
            'description' => 'Bahan Japan Drill bordir komputer 4 titik.',
            'image' => $initialImage,
        ])->assertRedirect(route('admin.cms.portfolios.index'));

        $portfolio = Portfolio::where('title', 'Seragam PDH Dinas Kabupaten Cirebon (120 Pcs)')->firstOrFail();
        $firstPath = $portfolio->image;
        Storage::disk('public')->assertExists($firstPath);

        // Public gallery immediately displays new portfolio
        $this->get(route('public.gallery'))
            ->assertOk()
            ->assertSee('Seragam PDH Dinas Kabupaten Cirebon (120 Pcs)');

        // Replace image on update -> old image deleted, new image stored
        $replacementImage = UploadedFile::fake()->image('seragam-pdh-revisi.png', 900, 700);
        $this->actingAs($this->admin)->put(route('admin.cms.portfolios.update', $portfolio), [
            'title' => 'Seragam PDH Dinas Kabupaten Cirebon (150 Pcs)',
            'category' => 'Seragam & Bordir Komputer',
            'description' => 'Penambahan kuota 150 pcs bordir komputer.',
            'image' => $replacementImage,
        ])->assertRedirect(route('admin.cms.portfolios.index'));

        $secondPath = $portfolio->fresh()->image;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Delete portfolio -> stored image deleted from disk
        $this->actingAs($this->admin)
            ->delete(route('admin.cms.portfolios.destroy', $portfolio))
            ->assertRedirect(route('admin.cms.portfolios.index'));

        Storage::disk('public')->assertMissing($secondPath);
        $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
    }

    public function test_portfolio_upload_rejects_non_image_mime_types_and_non_admin_users(): void
    {
        Storage::fake('public');

        $invalidPdf = UploadedFile::fake()->create('dokumen.pdf', 200, 'application/pdf');

        $this->actingAs($this->admin)
            ->post(route('admin.cms.portfolios.store'), [
                'title' => 'File Tidak Valid',
                'category' => 'Sablon',
                'image' => $invalidPdf,
            ])
            ->assertSessionHasErrors('image');

        $staff = User::where('email', 'staff@gresscollection.id')->firstOrFail();
        $customer = User::where('email', 'pelanggan@gresscollection.id')->firstOrFail();

        $this->actingAs($staff)->post(route('admin.cms.services.store'), [
            'name' => 'Ilegal',
            'description' => 'Ditolak RBAC',
        ])->assertForbidden();

        $this->actingAs($customer)->post(route('admin.cms.pages.store'), [
            'title' => 'Ilegal',
            'content' => 'Ditolak RBAC',
            'status' => PageStatus::PUBLISHED->value,
        ])->assertForbidden();
    }
}
