<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_loads_and_displays_seeded_company_profile_and_catalog(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Setiap Ide, Kami Wujudkan Menjadi Karya.');
        $response->assertSee('Desain Pilihanmu, Kami Wujudkan.');
        $response->assertSee('Konveksi Kaos');
        $response->assertSee('Sablon Manual & DTF');
        $response->assertSee('Kaos Signature Cirebon Heritage Combed 30s');
        $response->assertSee('Kaos Gathering Komunitas Otomotif Cirebon Raya (250 Pcs)');
    }

    public function test_about_page_loads_dynamic_published_page_from_database(): void
    {
        $response = $this->get(route('public.about'));

        $response->assertOk();
        $response->assertSee('Tentang Gress Collection Kaos & Sablon');
        $response->assertSee('Bapak Selamet Riyadi');
        $response->assertSee('Desa Wanakaya');
    }

    public function test_services_page_displays_all_seeded_services(): void
    {
        $response = $this->get(route('public.services'));

        $response->assertOk();
        $response->assertSee('Konveksi Kaos');
        $response->assertSee('Sablon Manual & DTF');
        $response->assertSee('Bordir Komputer');
        $response->assertSee('Seragam & Jaket');
        $response->assertSee('Percetakan Spanduk/Baliho/ID Card');
    }

    public function test_gallery_page_displays_seeded_portfolios_and_categories(): void
    {
        $response = $this->get(route('public.gallery'));

        $response->assertOk();
        $response->assertSee('Karya yang Berbicara Lewat Detail.');
        $response->assertSee('Kaos Gathering Komunitas Otomotif Cirebon Raya (250 Pcs)');
        $response->assertSee('Kemeja PDL & Bordir Komputer Karang Taruna Gunungjati (80 Pcs)');
    }

    public function test_contact_and_location_pages_display_real_cirebon_details_and_accept_messages(): void
    {
        $contactResponse = $this->get(route('public.contact'));
        $contactResponse->assertOk();
        $contactResponse->assertSee('Bapak Selamet Riyadi');
        $contactResponse->assertSee('081214700434');
        $contactResponse->assertSee('082127883011');
        $contactResponse->assertSee('0898655318');

        $postResponse = $this->post(route('public.contact.send'), [
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@cirebon.id',
            'topic' => 'Seragam Komunitas 60 Pcs',
            'message' => 'Mohon info estimasi pengerjaan kaos combed 24s sablon plastisol.',
        ]);

        $postResponse->assertRedirect(route('public.contact'));
        $postResponse->assertSessionHas('success');

        $locationResponse = $this->get(route('public.location'));
        $locationResponse->assertOk();
        $locationResponse->assertSee('-6.665346, 108.539367');
        $locationResponse->assertSee('maps.google.com/maps?q=-6.665346,108.539367');
    }

    public function test_products_and_custom_order_public_entry_pages_resolve_cleanly(): void
    {
        $productsResponse = $this->get(route('public.products'));
        $productsResponse->assertOk();
        $productsResponse->assertSee('Kaos Signature Cirebon Heritage Combed 30s');

        $filteredResponse = $this->get(route('public.products', ['kategori' => 'jaket-dan-sweater']));
        $filteredResponse->assertOk();
        $filteredResponse->assertSee('Hoodie Pullover Fleece Heavyweight 280gsm');

        $customOrderResponse = $this->get(route('public.custom-order'));
        $customOrderResponse->assertOk();
        $customOrderResponse->assertSee('Wujudkan Desainmu Bersama Gress Collection.');
    }
}
