<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageStatus;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'tentang-kami',
                'title' => 'Tentang Gress Collection Kaos & Sablon',
                'content' => 'Gress Collection Kaos & Sablon merupakan usaha konveksi, sablon, bordir komputer, dan percetakan terpercaya di Cirebon yang dipimpin oleh Bapak Selamet Riyadi. Berlokasi strategis di Jl. Raya Sunan Gunung Jati No. 05 / No. 347/04, Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151, kami melayani kebutuhan pakaian ready stock maupun produksi custom untuk komunitas, sekolah, instansi pemerintah, perusahaan, hingga event skala besar dengan standar kontrol kualitas (QC) yang ketat.',
                'status' => PageStatus::PUBLISHED->value,
            ],
            [
                'slug' => 'cara-pemesanan',
                'title' => 'Panduan Pemesanan Ready Stock & Custom Order',
                'content' => '1. Pembelian Ready Stock: Pilih produk dan varian ukuran/warna di katalog, masukkan ke keranjang, pilih metode pengambilan di workshop Cirebon atau pengiriman, lalu unggah bukti pembayaran untuk diverifikasi Admin. 2. Pemesanan Custom Konveksi/Sablon: Ajukan formulir spesifikasi produk beserta file desain, Admin akan meninjau dan mengirimkan Quotation (penawaran harga resmi). Setelah disetujui dan dibayar, pesanan langsung masuk ke antrean produksi workshop dan progresnya dapat dipantau secara transparan.',
                'status' => PageStatus::PUBLISHED->value,
            ],
            [
                'slug' => 'kontak-workshop',
                'title' => 'Kontak & Lokasi Workshop Gress Collection',
                'content' => 'Alamat Workshop & Galeri: Jl. Raya Sunan Gunung Jati No. 05 / No. 347/04, Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151. Layanan Konsultasi & Pemesanan WhatsApp: 081214700434 / 082127883011 / 0898655318. Jam Operasional: Senin – Sabtu, pukul 08.00 – 17.00 WIB.',
                'status' => PageStatus::PUBLISHED->value,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }

        $services = [
            [
                'name' => 'Konveksi Kaos',
                'description' => 'Produksi kaos oblong, polo shirt, dan kaos event berbahan Cotton Combed 24s/30s berkualitas tinggi dengan jahitan rantai rapi dan presisi ukuran.',
                'icon' => 'shirt',
            ],
            [
                'name' => 'Sablon Manual & DTF',
                'description' => 'Layanan sablon manual (Plastisol, Rubber, Discharge) untuk pesanan partai besar serta sablon Digital Transfer Film (DTF) full color yang tajam dan tahan cuci.',
                'icon' => 'palette',
            ],
            [
                'name' => 'Bordir Komputer',
                'description' => 'Bordir komputer presisi tinggi untuk logo instansi, emblem komunitas, kemeja PDH/PDL, polo shirt, jaket, dan topi.',
                'icon' => 'sparkles',
            ],
            [
                'name' => 'Seragam & Jaket',
                'description' => 'Pembuatan kemeja kerja PDH/PDL, seragam olahraga sekolah, hoodie, crewneck, varsity, hingga jaket almamater dan komunitas.',
                'icon' => 'layers',
            ],
            [
                'name' => 'Percetakan Spanduk/Baliho/ID Card',
                'description' => 'Layanan pendukung kebutuhan promosi dan event meliputi cetak spanduk outdoor/indoor, baliho, X-banner, lanyard, dan ID Card panitia.',
                'icon' => 'printer',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['name' => $service['name']], $service);
        }

        $portfolios = [
            [
                'title' => 'Kaos Gathering Komunitas Otomotif Cirebon Raya (250 Pcs)',
                'image' => 'portfolios/kaos-komunitas-cirebon.jpg',
                'description' => 'Kaos Cotton Combed 30s Jet Black dengan sablon Plastisol 5 warna depan-belakang untuk acara Jambore Otomotif Cirebon.',
                'category' => 'Sablon Manual & Konveksi Kaos',
            ],
            [
                'title' => 'Kemeja PDL & Bordir Komputer Karang Taruna Gunungjati (80 Pcs)',
                'image' => 'portfolios/pdl-karang-taruna-gunungjati.jpg',
                'description' => 'Kemeja lapangan bahan American Drill kombinasi navy-khaki lengkap dengan 4 titik bordir komputer logo organisasi.',
                'category' => 'Seragam & Bordir Komputer',
            ],
            [
                'title' => 'Jersey Full Print & Spanduk Turnamen Futsal Pelajar Cirebon',
                'image' => 'portfolios/jersey-spanduk-futsal.jpg',
                'description' => 'Paket produksi 12 set jersey tim, ID Card panitia, serta spanduk dan backdrop utama turnamen.',
                'category' => 'Jersey & Percetakan Event',
            ],
            [
                'title' => 'Hoodie Fleece Custom Angkatan SMK Negeri Cirebon (140 Pcs)',
                'image' => 'portfolios/hoodie-angkatan-smk.jpg',
                'description' => 'Jaket hoodie Cotton Fleece 280gsm warna maroon dengan kombinasi sablon DTF punggung dan bordir dada.',
                'category' => 'Seragam & Jaket',
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(['title' => $portfolio['title']], $portfolio);
        }
    }
}
