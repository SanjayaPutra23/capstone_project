# Panduan Deployment Lingkungan Staging — Gress Collection Integrated Business System

Dokumen ini merupakan prosedur operasional standar (SOP) untuk merilis aplikasi **Gress Collection Integrated Business System** (`v1.0-modul3`) ke server **Staging**.

---

## 1. Prasyarat Infrastruktur Server

- **Sistem Operasi:** Ubuntu Server 22.04 / 24.04 LTS (atau Windows Server dengan Nginx/Apache).
- **PHP:** `8.3+` dengan ekstensi aktif: `pdo_pgsql`, `pgsql`, `gd`, `fileinfo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `zip`.
- **Database:** PostgreSQL `15+` (disarankan PostgreSQL 16–19).
- **Package Manager:** Composer `2.7+` dan Node.js `20 LTS+` / `22+` (dengan `npm`).
- **Web Server:** Nginx atau Apache dengan SSL/TLS aktif (`HTTPS`) yang mengarah ke direktori `public/`.

---

## 2. Penyiapan Database PostgreSQL Staging

Jalankan perintah berikut melalui `psql` sebagai superuser PostgreSQL untuk membuat role terisolasi dan database staging:

```sql
CREATE ROLE gress_staging_user WITH LOGIN PASSWORD 'GANTI_DENGAN_PASSWORD_KUAT';
CREATE DATABASE gress_collection_staging OWNER gress_staging_user ENCODING 'UTF8';
GRANT ALL PRIVILEGES ON DATABASE gress_collection_staging TO gress_staging_user;
```

---

## 3. Langkah Instalasi & Konfigurasi Aplikasi

```bash
# 1. Clone repositori dan checkout tag rilis Modul 3
git clone https://github.com/SanjayaPutra23/capstone_project.git /var/www/gress-collection-staging
cd /var/www/gress-collection-staging
git checkout v1.0-modul3

# 2. Instal dependensi PHP tanpa paket development
composer install --no-dev --optimize-autoloader --no-interaction

# 3. Salin template konfigurasi staging & buat APP_KEY unik
cp .env.staging.example .env
# Sesuaikan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, dan APP_URL di .env
php artisan key:generate --force

# 4. Buat symbolic link penyimpanan publik (portofolio, produk, bukti bayar, desain custom)
php artisan storage:link

# 5. Pastikan izin direktori tulis untuk user web server (mis. www-data)
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

---

## 4. Migrasi Database, Seeding Data Awal, & Build Frontend

```bash
# 1. Jalankan seluruh migrasi skema PostgreSQL (24 tabel bisnis + tabel sistem + indeks komposit)
php artisan migrate --force

# 2. Jalankan seeder data awal (Role, Akun Demo Staging, Profil Usaha Cirebon, & Katalog Awal)
php artisan db:seed --force

# 3. Kompilasi aset produksi Tailwind CSS v4 & Chart.js melalui Vite
npm ci
npm run build
```

> **Catatan Keamanan Staging:** Segera perbarui kata sandi akun `admin@gresscollection.id` setelah login pertama pada server staging publik.

---

## 5. Optimasi Cache & Queue Worker

```bash
# Bersihkan cache lama lalu simpan konfigurasi, rute, dan tampilan terkompilasi
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart worker antrean latar belakang (bila Supervisor aktif)
php artisan queue:restart
```

Contoh konfigurasi worker Supervisor (`/etc/supervisor/conf.d/gress-staging-worker.conf`):

```ini
[program:gress-staging-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/gress-collection-staging/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/gress-collection-staging/storage/logs/worker.log
```

---

## 6. Checklist Smoke Test Pasca-Deployment

Verifikasi seluruh poin berikut setelah proses deployment selesai:

1. **Company Profile Publik (`/`):**
   - Halaman `Beranda`, `Tentang Kami`, `Produk`, `Layanan`, `Pesanan Custom`, `Galeri`, `Kontak`, dan `Lokasi` memuat CSS/JS Vite (`200 OK`), gambar tampil utuh, dan embed peta Gunungjati Cirebon berfungsi.
2. **Autentikasi & RBAC (`/login`, `/register`):**
   - Login sebagai `admin`, `staff`, dan `customer` mengarahkan ke dasbor masing-masing.
   - Akses silang peran (mis. `staff` membuka `/admin/reports` atau `customer` membuka `/staff/productions`) dikembalikan dengan halaman **HTTP 403 Akses Ditolak**.
3. **Alur Ready Stock & Pemotongan Stok Atomik:**
   - Pelanggan menambah varian ke keranjang -> Checkout -> Unggah bukti bayar (`JPG`/`PNG`/`PDF` <= 10 MB) -> Admin memverifikasi -> Stok varian & inventaris berkurang tepat satu kali dan tercatat di `Riwayat Mutasi Stok`.
4. **Alur Custom Order & Strict Verification Gate:**
   - Pelanggan mengajukan spesifikasi & file desain -> Admin menerbitkan Quotation -> Pelanggan menyetujui Quotation -> Tiket otomatis muncul di `Antrean Produksi`.
5. **Ruang Kerja Staf Produksi & Loop QC:**
   - Staf memperbarui tahapan produksi tanpa melihat nominal harga (`Rp`) -> Uji QC `Tidak Lolos` memicu status `Revisi Produksi` -> Uji QC `Lolos` menyelesaikan produksi & pesanan induk.
6. **Biaya Produksi (HPP) & Ekspor Laporan Bisnis:**
   - Admin mencatat biaya produksi, grafik `Chart.js` tampil di Dasbor Eksekutif, serta tombol **Unduh CSV (Excel)** dan **Unduh Laporan PDF** menghasilkan berkas valid.
