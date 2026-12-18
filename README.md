# Gress Collection Integrated Business System

Sistem Informasi Bisnis Terintegrasi berbasis web untuk **Gress Collection Kaos & Sablon** (Pemilik: **Bapak Selamet Riyadi** — Jl. Raya Sunan Gunung Jati No. 05 / No. 347/04, Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon, Jawa Barat 45151).

Aplikasi ini mengintegrasikan **Company Profile & CMS**, **Toko Online Ready Stock**, **Pemesanan Custom Konveksi/Sablon/Bordir & Quotation**, **Manajemen Inventaris 3 Kategori**, **Antrean Produksi & Quality Control (QC) Workshop**, serta **Pencatatan Biaya Produksi (HPP) & Laporan Estimasi Keuntungan**.

---

## 1. Tech Stack & Arsitektur

- **Backend:** PHP `8.3+`, Laravel `13` (`MVC + Service Layer + Form Requests + Policies`)
- **Frontend:** Laravel Blade, Tailwind CSS `v4` (via Vite `8`), `Chart.js` (code-split analytics)
- **Database:** PostgreSQL (`decimal(15,2)`, `jsonb`, transaksi atomik `DB::transaction()` + `lockForUpdate()`)
- **Pelaporan & Ekspor:** `barryvdh/laravel-dompdf` (`application/pdf`) & Streamed CSV UTF-8 BOM (Excel-ready)
- **Pengujian Otomatis:** PHPUnit `12` dengan database isolasi `gress_collection_test`

### Struktur Arsitektur Utama
```text
app/
├── Enums/               # 13 PHP Backed Enums dengan label Bahasa Indonesia
├── Http/
│   ├── Controllers/     # Thin Controllers terpisah per domain (Public, Auth, Customer, Staff, Admin)
│   ├── Middleware/      # EnsureUserHasRole (RBAC ketat 3 peran -> HTTP 403)
│   └── Requests/        # Validasi input & MIME/ukuran berkas di sisi server
├── Models/              # 24 Eloquent Models selaras Class Diagram & SRS
├── Policies/            # Otorisasi granular (CMS, Produk, Inventaris, Pesanan, Custom Order, Produksi, HPP)
└── Services/            # Logika bisnis & transaksi atomik (Auth, Cms, Catalog, Cart, Order, CustomOrder, Inventory, Production, ProductionCost, StaffManagement, Report)
```

---

## 2. Peran Pengguna & Akun Demo Seeder

| Peran | Email Login | Kata Sandi | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Pemilik & Admin** (`admin`) | `admin@gresscollection.id` | `password123` | Dasbor Eksekutif (Chart.js), CMS, Katalog & Varian, Verifikasi Pembayaran, Review Custom Order & Quotation, Inventaris, Monitoring Produksi/QC, HPP, Manajemen Staf, Laporan PDF/CSV |
| **Staf Produksi** (`staff`) | `staff@gresscollection.id` | `password123` | Ruang Kerja Produksi non-finansial (antrean, spesifikasi ukuran/sablon, unduh file desain, update tahapan produksi, Quality Control & revisi) — **0% eksposur harga/keuangan** |
| **Pelanggan** (`customer`) | `pelanggan@gresscollection.id` | `password123` | Belanja Ready Stock, Keranjang, Checkout, Unggah Bukti Bayar, Ajukan/Revisi Custom Order, Persetujuan Quotation, Pelacakan Produksi & QC Real-Time |

---

## 3. Instalasi & Menjalankan Proyek Secara Lokal

1. **Clone repositori & instal dependensi:**
   ```bash
   git clone https://github.com/SanjayaPutra23/capstone_project.git
   cd capstone_project
   composer install
   npm install
   ```
2. **Konfigurasi environment & PostgreSQL:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan `DB_CONNECTION=pgsql`, `DB_PORT`, `DB_DATABASE=gress_collection`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`, serta buat database `gress_collection` (dan `gress_collection_test` untuk PHPUnit) di PostgreSQL.
3. **Migrasi, seeding, storage link & build aset:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   ```
4. **Menjalankan server & pengujian otomatis:**
   ```bash
   php artisan serve
   php artisan test
   ```

---

## 4. Ringkasan Git Workflow & Pull Request (Phase 1 – Phase 7)

Seluruh pengembangan mematuhi proteksi branch `main` (tanpa push langsung ke `main`), menggunakan feature branch terpisah, Conventional Commits, dan proses Pull Request Review:

1. **PR #1 (`feat/phase1-setup-architecture-db`):** Inisialisasi Laravel 13, 13 Enum, 24 tabel PostgreSQL, 24 Model, 4 Seeder, dan base layout Figma.
2. **PR #2 (`feat/phase2-auth-rbac-cms`):** Autentikasi multi-peran, RBAC middleware & policies, Company Profile publik 1:1 Figma, dan CMS Admin.
3. **PR #3 (`feat/phase3-readystock-inventory`):** Katalog Ready Stock, keranjang, checkout, verifikasi pembayaran atomik (`lockForUpdate()`), dan inventaris 3 kategori.
4. **PR #4 (`feat/phase4-custom-order-quotation`):** Pengajuan Custom Order, unggah desain maks. 10 MB, siklus revisi, Quotation, dan *Strict Verification Gate*.
5. **PR #5 (`feat/phase5-production-qc`):** Ruang kerja produksi Staf (isolasi finansial ketat), progres tahapan, Quality Control & loop revisi cacat, serta pelacakan real-time.
6. **PR #6 (`feat/phase6-cost-reporting-conflict`):** Biaya produksi (HPP), CRUD akun Staf, Dasbor Eksekutif Chart.js, Laporan PDF/CSV, serta simulasi & resolusi Merge Conflict (`552f7f3`).
7. **PR #7 (`chore/phase7-polish-staging-docs`):** Audit responsivitas UI, optimasi indeks komposit PostgreSQL, pengujian `EndToEndWorkflowTest`, panduan Staging, dan rilis `v1.0-modul3`.

Detail lengkap riwayat PR, review, dan resolusi konflik tercatat di [`docs/git-workflow-log.md`](docs/git-workflow-log.md), [`docs/sprint-report-modul3.md`](docs/sprint-report-modul3.md), dan [`docs/staging-deployment.md`](docs/staging-deployment.md).

---

## 5. Checklist Code Review Pull Request Tim

- [x] Branch fitur dibuat dari `main` terbaru dan tidak ada push langsung ke `main`.
- [x] Seluruh form memiliki `@csrf`, output Blade ter-escape `{{ }}`, dan upload file tervalidasi MIME & ukuran maks.
- [x] Transaksi kritis (verifikasi pembayaran, mutasi stok, Verification Gate, tahapan produksi & QC, HPP) berjalan di dalam `DB::transaction()` + `lockForUpdate()`.
- [x] `npm run build` dan `php artisan test` lulus 100% dengan 0 kegagalan.
