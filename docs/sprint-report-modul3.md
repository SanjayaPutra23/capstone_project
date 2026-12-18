# Laporan Akhir Eksekusi Sprint 1 & Sprint 2 — Modul 3 Capstone Project

**Proyek:** Gress Collection Integrated Business System  
**Mitra UMKM:** Gress Collection Kaos & Sablon (Pemilik: Bapak Selamet Riyadi — Desa Wanakaya, Kec. Gunungjati, Kab. Cirebon)  
**Repositori GitHub:** `https://github.com/SanjayaPutra23/capstone_project.git`  
**Versi Rilis:** `v1.0-modul3`  

---

## 1. Ringkasan Capaian Sprint 1 (Phase 1 – Phase 3)

- **Fondasi Arsitektur & Database (Phase 1 — PR #1 `5d7c614`):**
  - Inisialisasi Laravel `13`, Blade, Tailwind CSS `v4` + Vite `8`, serta pola arsitektur `MVC + Service Layer + Form Requests + Policies`.
  - Implementasi penuh 13 PHP Backed Enums berbahasa Indonesia, 24 tabel migrasi PostgreSQL (`decimal(15,2)`, `jsonb`, relasi FK ketat), 24 Eloquent Models, dan 4 Indonesian Seeders realistis.
- **Autentikasi, RBAC 3 Peran & Company Profile CMS (Phase 2 — PR #2 `0292dc9`):**
  - Autentikasi aman (`Login`, `Register` otomatis `customer`, `Logout` dengan regenerasi session/CSRF) dan middleware `EnsureUserHasRole` (`role:admin`, `role:staff`, `role:customer`) dengan halaman error `403`.
  - Website Company Profile publik 1:1 selaras desain Figma (`Beranda` + `HeroSlider`, `Tentang Kami`, `Layanan`, `Galeri`, `Kontak`, `Lokasi` Google Maps Cirebon) yang terhubung langsung ke CMS Admin (`Pages`, `Services`, `Portfolios`).
- **E-Commerce Ready Stock & Manajemen Inventaris 3 Kategori (Phase 3 — PR #3 `80b8f1f`):**
  - Katalog produk & pemilih varian ukuran/warna, keranjang belanja, checkout (`pickup`/`delivery`), dan unggah bukti bayar (`JPG`/`JPEG`/`PNG`/`PDF` maks. 10 MB).
  - Verifikasi pembayaran Admin secara atomik (`DB::transaction()` + `lockForUpdate()`) yang memotong stok `product_variants` & `inventories` tanpa *double-counting* serta mencatat `InventoryMovement` (`out`).
  - Master inventaris 3 kategori (`produk_jadi`, `kaos_polos`, `bahan_sablon`), mutasi stok atomik (`in`/`out`), dan deteksi dini peringatan stok minimum (`stock <= min_stock`).

---

## 2. Ringkasan Capaian Sprint 2 (Phase 4 – Phase 7)

- **Custom Order, Siklus Revisi & Strict Verification Gate Quotation (Phase 4 — PR #4 `3fcf723`):**
  - Pengajuan spesifikasi terstruktur (`product_type`, `color`, `size_breakdown` S–XXL dengan kalkulasi otomatis, `printing_type`, `specification`) dan unggah multi-file desain (`JPG`/`JPEG`/`PNG`/`PDF` maks. 10 MB) dengan unduhan terproteksi `CustomOrderPolicy::viewFile`.
  - *Strict Verification Gate* (`DB::transaction()` + `lockForUpdate()`): pesanan custom tidak dapat masuk ke tabel `productions` sebelum Admin menerbitkan Quotation resmi dan Pelanggan menyetujuinya dalam masa berlaku `valid_until`.
- **Ruang Kerja Produksi Staf, Loop Quality Control & Pelacakan Real-Time (Phase 5 — PR #5 `55e3c3b`):**
  - Ruang kerja workshop kontras tinggi khusus `Production Staff` dengan **isolasi finansial 100%** (tanpa eksposur harga, Quotation, pembayaran, maupun HPP).
  - Progres tahapan produksi (`queued` -> `cutting` -> `printing_embroidery` -> `sewing_finishing` -> `qc`) beserta `ProductionLog`, serta siklus `QualityControl` (`failed` -> `revision` loop pengerjaan ulang -> `passed` -> `completed` + sinkronisasi otomatis status pesanan induk).
- **Manajemen Biaya (HPP), Staf, Dashboard Chart.js & Laporan PDF/CSV (Phase 6 — PR #6 `00390e8`):**
  - Pencatatan HPP produksi (`material_cost`, `labor_cost`, `other_cost`) dengan kalkulasi `total_cost` otomatis di sisi server, serta CRUD akun `Production Staff` dengan proteksi larangan penghapusan akun non-staf.
  - Dashboard Eksekutif Admin berbasis `Chart.js` serta Laporan Bisnis dengan filter tanggal, produk terlaris, kategori custom terpopuler, penyimpanan arsip `reports`, ekspor **CSV UTF-8 BOM** (siap Excel), dan ekspor **PDF A4** (`barryvdh/laravel-dompdf`).
- **Audit UI, Optimasi Indeks PostgreSQL, Pengujian E2E & Kesiapan Staging (Phase 7 — PR #7):**
  - Perbaikan responsivitas mobile slide-over drawer pada 3 portal peran, form pencarian header aktif, konsolidasi kueri agregasi status menjadi satu `GROUP BY` terindeks, penambahan migrasi indeks komposit (`2026_12_18_000025_add_composite_performance_indexes`), pengujian `EndToEndWorkflowTest`, serta paket dokumentasi Staging (`.env.staging.example` & `docs/staging-deployment.md`).

---

## 3. Rekapitulasi Metrik Pengujian Otomatis (PHPUnit 12 + PostgreSQL)

Seluruh pengujian dijalankan pada database PostgreSQL terisolasi (`gress_collection_test`) menggunakan `RefreshDatabase`:

| No | Suite Pengujian | Fokus Verifikasi | Status |
| :---: | :--- | :--- | :---: |
| 1 | `Tests\Unit\ExampleTest` | Pemeriksaan dasar unit test runner | `PASSED` |
| 2 | `Tests\Feature\PublicPagesTest` | Seluruh halaman publik Company Profile, filter katalog, & formulir kontak | `PASSED` |
| 3 | `Tests\Feature\AuthAndRbacTest` | Registrasi pelanggan, login 3 peran, proteksi RBAC (`403`), & update profil | `PASSED` |
| 4 | `Tests\Feature\AdminCmsTest` | CRUD CMS Halaman, Layanan, & Portofolio (upload/ganti/hapus gambar) | `PASSED` |
| 5 | `Tests\Feature\InventoryManagementTest` | Inventaris 3 kategori, mutasi stok atomik, sinkronisasi varian, & low-stock alert | `PASSED` |
| 6 | `Tests\Feature\ReadyStockOrderAndVerificationTest` | Keranjang, checkout, validasi bukti bayar 10 MB, verifikasi atomik, & rollback stok | `PASSED` |
| 7 | `Tests\Feature\CustomOrderAndQuotationTest` | Custom order, revisi desain, Quotation, Strict Verification Gate, & proteksi file | `PASSED` |
| 8 | `Tests\Feature\ProductionAndQcTest` | Tahapan produksi, loop gagal/lolos QC, isolasi finansial Staf, & live tracking | `PASSED` |
| 9 | `Tests\Feature\CostReportingAndStaffTest` | Kalkulasi HPP server-side, CRUD Staf, KPI Chart.js, snapshot, & ekspor PDF/CSV | `PASSED` |
| 10 | `Tests\Feature\EndToEndWorkflowTest` | Alur bisnis terintegrasi penuh dari hulu ke hilir lintas 3 peran pengguna | `PASSED` |

- **Total Test Lulus:** **43 / 43 Passed (`0` Failed)**
- **Total Assertions:** **617 Assertions**
- **Build Aset Produksi (`npm run build`):** **Sukses (`0` Error — Vite `v8.4.4`)**

---

## 4. Ringkasan Tata Kelola Git, Pull Request & Bukti Resolusi Merge Conflict

- **Disiplin Branching:** 0 commit langsung ke `main`; seluruh perubahan melewati 7 feature/chore branch (`PR #1` s.d. `PR #7`) dengan format Conventional Commits.
- **Bukti Simulasi & Resolusi Merge Conflict (Phase 6):**
  - **Base Commit:** `092c721` (`docs: initialize sprint report draft for Modul 3`)
  - **Branch Konflik:** `chore/phase6-conflict-demo` (`acfd0b2`) di-merge ke `feat/phase6-cost-reporting-conflict` (`ea3377a`) memicu konflik konten nyata pada `docs/sprint-report-modul3.md`.
  - **Commit Resolusi:** `552f7f3` (`fix(git): resolve merge conflict in docs/sprint-report-modul3.md`), menggabungkan kedua pembaruan secara bersih dengan **0 conflict markers** tersisa di repositori.
- **Tag Rilis Akhir:** Annotated Git Tag `v1.0-modul3`.
