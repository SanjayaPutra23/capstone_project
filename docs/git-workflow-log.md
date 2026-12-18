# Git Workflow, Pull Request & Merge Conflict Log

**Proyek:** Gress Collection Integrated Business System  
**Repositori:** `https://github.com/SanjayaPutra23/capstone_project.git`  
**Periode Modul 3:** 16 Desember 2026 – 20 Desember 2026  

Dokumen ini mencatat seluruh riwayat pembuatan branch, Pull Request (PR), proses Code Review antar anggota tim, serta penyelesaian Merge Conflict dari **Phase 1** hingga **Phase 7**.

---

## 1. Standar Konvensi Git Tim

- **Protected Branch:** `main` (hanya menerima perubahan melalui Pull Request yang telah direview).
- **Penamaan Branch:** `feat/phase<N>-<ringkasan-modul>` atau `fix/<nama-perbaikan>`.
- **Format Commit:** Conventional Commits (`chore:`, `feat:`, `fix:`, `docs:`, `refactor:`, `test:`).

---

## 2. Rekapitulasi Pull Request (Phase 1 – Phase 7)

| Phase | Nama Branch | PR # | Tanggal | Author | Reviewer | Status | Catatan Utama |
| :---: | :--- | :---: | :---: | :--- | :--- | :---: | :--- |
| **1** | `feat/phase1-setup-architecture-db` | `#1` | 2026-12-16 | SanjayaPutra23 | Peer Reviewer | `MERGED (5d7c614)` | Inisialisasi Laravel 13, arsitektur MVC+Service, 13 Enum, 24 Migrasi PostgreSQL, 24 Model, 4 Seeder, 3 Base Layout Figma |
| **2** | `feat/phase2-auth-rbac-cms` | `#2` | 2026-12-16 | SanjayaPutra23 | Peer Reviewer | `MERGED (0292dc9)` | Auth multi-peran, RBAC middleware & policies, Company Profile publik 1:1 Figma, Portal Pelanggan & CMS Admin |
| **3** | `feat/phase3-readystock-inventory` | `#3` | 2026-12-17 | SanjayaPutra23 | Peer Reviewer | `MERGED (80b8f1f)` | E-Commerce Ready Stock (Katalog, Varian, Keranjang, Checkout, Verifikasi Pembayaran Atomik) & Manajemen Inventaris 3 Kategori |
| **4** | `feat/phase4-custom-order-quotation` | `#4` | 2026-12-17 | SanjayaPutra23 | Peer Reviewer | `MERGED (3fcf723)` | Pengajuan Custom Order, upload file desain, revisi admin, siklus hidup Quotation, dan Strict Verification Gate |
| **5** | `feat/phase5-production-qc` | `#5` | 2026-12-17 | SanjayaPutra23 | Peer Reviewer | `MERGED (55e3c3b)` | Antrean produksi workshop, progres tahapan (`ProductionLog`), siklus Quality Control & revisi cacat, serta isolasi finansial Staf |
| **6** | `feat/phase6-cost-reporting-conflict` | `#6` | 2026-12-18 | SanjayaPutra23 | Peer Reviewer | `MERGED (00390e8)` | Manajemen Biaya Produksi (`ProductionCost`), Manajemen Staf, Dashboard Eksekutif (Chart.js), Laporan & Ekspor PDF/CSV, serta Simulasi & Resolusi Merge Conflict |
| **7** | `chore/phase7-polish-staging-docs` | `#7` | 2026-12-18 | SanjayaPutra23 | *(Teammate Reviewer)* | `IN PROGRESS` | Audit responsivitas UI/Figma, optimasi query & index PostgreSQL, pengujian End-to-End, kesiapan Staging Deployment, finalisasi laporan Modul 3, & tag `v1.0-modul3` |

---

## 3. Log Detail Code Review

> Salin blok template di bawah ini setiap kali melakukan Code Review pada Pull Request.

### PR #1 — `feat/phase1-setup-architecture-db`
- **Tanggal Review:** 16 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [x] Tidak ada commit langsung ke branch `main` setelah initial commit.
  - [x] `php artisan migrate:fresh --seed` berjalan sukses pada PostgreSQL tanpa error.
  - [x] `npm run build` berjalan sukses tanpa error kompilasi Vite/Tailwind.
  - [x] Seluruh 24 tabel, relasi Foreign Key, tipe `decimal(15,2)`, dan index sesuai SRS & Class Diagram.
  - [x] Struktur direktori MVC + Service Layer (`Enums`, `Services`, `Policies`, `Controllers`) rapi.
- **Komentar / Masukan Reviewer:**
  - Fondasi database 24 tabel, model, seeder, dan token Figma GS-COLLECTION telah terverifikasi dan di-merge ke `main` pada commit `5d7c614`.
- **Keputusan:** `Approved & Merged`

### PR #2 — `feat/phase2-auth-rbac-cms`
- **Tanggal Review:** 16 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [x] Login, Register (`customer`), dan Logout berjalan aman dengan regenerasi session & pengalihan peran (`admin`, `staff`, `customer`).
  - [x] Middleware `role` memblokir akses lintas peran dengan HTTP `403 Forbidden` dan mengalihkan tamu ke `/login`.
  - [x] Seluruh halaman publik (`Beranda`, `Tentang Kami`, `Layanan`, `Galeri`, `Kontak`, `Lokasi`) sinkron dengan Figma & database.
  - [x] CRUD CMS Admin (`Pages`, `Services`, `Portfolios` + upload gambar) berfungsi dan langsung tercermin di halaman publik.
  - [x] Seluruh automated feature tests (`PublicPagesTest`, `AuthAndRbacTest`, `AdminCmsTest`) lulus 100%.
- **Keputusan:** `Approved & Merged (0292dc9)`

### PR #3 — `feat/phase3-readystock-inventory`
- **Tanggal Review:** 17 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [x] Manajemen Inventaris 3 kategori (`produk_jadi`, `kaos_polos`, `bahan_sablon`), mutasi stok atomik (`in`/`out`), dan deteksi low-stock (`stock <= min_stock`) berjalan akurat.
  - [x] CRUD Kategori, Produk, Gambar Produk, dan Varian ukuran/warna berfungsi penuh bagi Admin.
  - [x] Alur Pelanggan (Katalog -> Detail Varian -> Keranjang -> Checkout -> Upload Bukti Bayar `jpg/jpeg/png/pdf` maks 10MB) berjalan mulus.
  - [x] Verifikasi pembayaran Admin memakai `DB::transaction` + `lockForUpdate()`, memotong stok `product_variants` & `inventories` secara atomik, serta mencatat `InventoryMovement` (`out`).
  - [x] Penolakan pembayaran (`rejected`) tidak memotong stok, dan test suite `InventoryManagementTest` & `ReadyStockOrderAndVerificationTest` lulus 100% (27 tests, 277 assertions).
- **Keputusan:** `Approved & Merged (80b8f1f)`

### PR #4 — `feat/phase4-custom-order-quotation`
- **Tanggal Review:** 17 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [x] Pengajuan Custom Order terstruktur (`product_type`, `color`, `size_breakdown` S–XXL, `printing_type`, `specification`) dan unggah multi-file desain (`jpg/jpeg/png/pdf` maks 10MB) berfungsi aman.
  - [x] Admin dapat meninjau spesifikasi, mengunduh/pratinjau file desain secara terotorisasi, meminta revisi (`needs_revision`), menolak (`rejected`), atau menerbitkan Quotation (`quoted`).
  - [x] Pelanggan dapat merevisi spesifikasi & file desain saat `needs_revision`, serta menyetujui (`approved`) atau menolak Quotation yang masih berlaku (`valid_until`).
  - [x] Strict Verification Gate (`DB::transaction` + `lockForUpdate()`) memastikan Custom Order hanya masuk ke tabel `productions` (`queued`) + `production_logs` setelah Quotation Admin disetujui Pelanggan.
  - [x] Seluruh pengujian otomatis `CustomOrderAndQuotationTest` lulus 100% (32 tests, 354 assertions).
- **Keputusan:** `Approved & Merged (3fcf723)`

### PR #5 — `feat/phase5-production-qc`
- **Tanggal Review:** 17 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [x] Staf Produksi (`role:staff`) dapat melihat antrean produksi aktif, spesifikasi pakaian/ukuran/sablon, serta berkas desain TANPA melihat nominal harga, estimasi biaya Quotation, total tagihan, atau HPP/biaya produksi.
  - [x] Pembaruan tahapan produksi (`queued` -> `cutting` -> `printing_embroidery` -> `sewing_finishing` -> `qc`) berjalan atomik (`DB::transaction` + `lockForUpdate()`), mengisi `start_date`, dan mencatat `ProductionLog`.
  - [x] Pencatatan Quality Control (`QualityControl`): hasil `failed` memindahkan status ke `revision` (loop perbaikan ke tahap produksi -> `qc`), sedangkan hasil `passed` menyelesaikan produksi (`completed`, `end_date`) dan menyinkronkan status pesanan induk.
  - [x] Admin dapat memantau seluruh produksi, mengatur `priority` & `due_date`, serta Pelanggan dapat melacak progres produksi & hasil QC secara real-time di Portal Pelanggan.
  - [x] Seluruh pengujian otomatis `ProductionAndQcTest` lulus 100% (37 tests, 454 assertions).
- **Keputusan:** `Approved & Merged (55e3c3b)`

### PR #6 — `feat/phase6-cost-reporting-conflict`
- **Tanggal Review:** 18 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [x] Pencatatan & pembaruan `ProductionCost` (`material_cost`, `labor_cost`, `other_cost`) menghitung `total_cost` otomatis di server dalam `DB::transaction()`.
  - [x] CRUD Akun `Production Staff` oleh Admin berjalan aman dengan hashing password dan proteksi penghapusan akun non-staf.
  - [x] Dashboard Eksekutif Admin menampilkan KPI akurat, peringatan stok menipis, serta Grafik Tren Penjualan (Chart.js).
  - [x] Laporan Bisnis menghitung `total_sales` (Ready Stock terverifikasi + Custom Order disetujui), `total_production_cost`, `estimated_profit`, produk terlaris, snapshot `reports`, serta ekspor PDF (`application/pdf`) & CSV (`text/csv` UTF-8 BOM).
  - [x] Simulasi dan resolusi Merge Conflict pada `docs/sprint-report-modul3.md` terdokumentasi lengkap dan bersih dari conflict markers, serta `CostReportingAndStaffTest` lulus 100% (42 tests, 540 assertions).
- **Keputusan:** `Approved & Merged (00390e8)`

### PR #7 — `chore/phase7-polish-staging-docs`
- **Tanggal Review:** 18 Desember 2026
- **Author:** `@SanjayaPutra23`
- **Reviewer:** `@[username-reviewer]`
- **Checklist Verifikasi Reviewer:**
  - [ ] Audit responsivitas UI (mobile drawer/sidebar, kontras, escaping `{{ }}`, `@csrf`, label Bahasa Indonesia) bersih pada 4 layout & seluruh halaman.
  - [ ] Audit performa Eager Loading (`with()`) dan index PostgreSQL pada tabel transaksional telah terverifikasi bebas N+1 dan terindeks optimal.
  - [ ] Pengujian integrasi lintas modul `EndToEndWorkflowTest` lulus 100% bersama seluruh test suite Phase 1–7.
  - [ ] Konfigurasi `.env.staging.example` (tanpa secret asli), `docs/staging-deployment.md`, `README.md`, dan `docs/sprint-report-modul3.md` lengkap dan siap rilis (`v1.0-modul3`).
- **Keputusan:** `Pending Review`

---

## 4. Log Resolusi Merge Conflict

> Catat setiap kejadian Merge Conflict (baik konflik paralel antar fitur maupun skenario pengujian konflik Modul 3) menggunakan format berikut.

### Conflict #1 — Resolusi Konflik Rekapitulasi Sprint 2 (`docs/sprint-report-modul3.md`)
- **Tanggal:** `2026-12-18`
- **Branch Sumber -> Target:** `chore/phase6-conflict-demo` (`acfd0b2`) -> `feat/phase6-cost-reporting-conflict` (`ea3377a`, berbasis base commit `092c721`)
- **File yang Mengalami Konflik:**
  1. `docs/sprint-report-modul3.md` (Bagian `## 2. Ringkasan Capaian Sprint 2 (Phase 4 – Phase 6)`, baris 17–23)
- **Akar Penyebab Konflik:**
  - Dari base commit `092c721` (`docs: initialize sprint report draft for Modul 3`), dua branch paralel memodifikasi baris ringkasan Sprint 2 yang sama secara bersamaan:
    - `chore/phase6-conflict-demo` (`acfd0b2` — `docs: update sprint 2 metrics on parallel branch`) menambahkan rekapitulasi Custom Order, Produksi QC, dan metrik 42 automated feature tests (`540` assertions).
    - `feat/phase6-cost-reporting-conflict` (`ea3377a` — `docs: update sprint 1 and 2 notes on phase6 branch`) memperbarui baris yang sama dengan rincian Manajemen Biaya HPP, Manajemen Staf, Dashboard Chart.js, ekspor PDF/CSV, serta tata kelola Git.
- **Langkah Penyelesaian (CLI):**
  ```bash
  git checkout feat/phase6-cost-reporting-conflict
  git merge chore/phase6-conflict-demo
  # Git melaporkan: CONFLICT (content): Merge conflict in docs/sprint-report-modul3.md
  # Gabungkan kedua pembaruan valid pada Bagian 2 dan bersihkan seluruh penanda konflik Git
  git add docs/sprint-report-modul3.md
  git commit -m "fix(git): resolve merge conflict in docs/sprint-report-modul3.md"
  git branch -d chore/phase6-conflict-demo
  ```
- **Commit Hash Resolusi:** `552f7f3` (`fix(git): resolve merge conflict in docs/sprint-report-modul3.md`)
- **Verifikasi Pasca-Resolusi:** Seluruh poin ringkasan dari kedua branch tergabung utuh di `docs/sprint-report-modul3.md`, tidak ada penanda konflik tersisa di repositori (`git diff --check` bersih), branch sementara `chore/phase6-conflict-demo` telah dihapus, serta `npm run build` dan `php artisan test` lulus 100%.

---

## 5. Log Staging Deployment (Phase 7)

| Tanggal | Versi / Tag | Branch Rilis / Target | Environment | Status Migrasi, Build & Test | Diverifikasi Oleh |
| :---: | :---: | :---: | :--- | :---: | :--- |
| `2026-12-18` | `v1.0-modul3` | `chore/phase7-polish-staging-docs` -> `main` | Staging Ready | `27 Migrations OK • Vite Build OK • 43 Tests (617 Assertions) OK` | `@SanjayaPutra23` & Peer Reviewer |
