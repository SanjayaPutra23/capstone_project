# Laporan Eksekusi Sprint 1 & Sprint 2 — Modul 3 Capstone Project

**Proyek:** Gress Collection Integrated Business System  
**Mitra UMKM:** Gress Collection Kaos & Sablon (Gunungjati, Kab. Cirebon)  
**Repositori:** `https://github.com/SanjayaPutra23/capstone_project.git`  

---

## 1. Ringkasan Capaian Sprint 1 (Phase 1 – Phase 3)

- **Fondasi Arsitektur & Database:** Laravel 13, Blade, Tailwind CSS v4, PostgreSQL (24 tabel, 13 PHP Backed Enums, 24 Model, 4 Seeder).
- **Autentikasi, RBAC & CMS:** Multi-role Auth (`admin`, `staff`, `customer`), proteksi middleware `role` + Policies, Company Profile publik 1:1 Figma, dan CMS Admin.
- **Toko Online & Inventaris:** Katalog Ready Stock, keranjang, checkout, verifikasi pembayaran atomik (`DB::transaction` + `lockForUpdate()`), dan inventaris 3 kategori.

## 2. Ringkasan Capaian Sprint 2 (Phase 4 – Phase 6)

- **Custom Order, Quotation & Produksi QC:** Siklus pengajuan desain maks. 10 MB, revisi, Strict Verification Gate Quotation, antrean workshop non-finansial, dan loop Quality Control selesai 100%.
- **Manajemen Biaya (HPP), Staf & Pelaporan Eksekutif:** Pencatatan HPP produksi di sisi server, CRUD akun Staf Produksi, Dashboard Eksekutif dengan grafik tren penjualan Chart.js, serta ekspor laporan PDF (`laravel-dompdf`) dan CSV UTF-8 BOM telah aktif.
- **Metrik Pengujian & Kualitas Sprint 2:** Seluruh 42 automated feature tests (540 assertions) pada PostgreSQL `gress_collection_test` telah lulus tanpa kegagalan.
- **Tata Kelola Git & Integrasi Tim:** Seluruh fitur dikembangkan pada branch terisolasi menggunakan Conventional Commits dan Pull Request Review tanpa push langsung ke `main`.
