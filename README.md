# SIP-IB — Sistem Informasi Pengelolaan Inventaris Barang Multi-Tenant

Aplikasi web **modular monolith** berbasis **Laravel** untuk mengelola inventaris barang banyak client dalam satu instans aplikasi dan satu database MySQL (`sip_ib_multi_client`) dengan isolasi data berbasis `client_id`.

Acuan kebutuhan: `SRS-SIPIB-MT-001` Versi 1.2 (26 Functional Requirements, 30 Test Cases).

---

## Prasyarat Sistem

- **PHP** ≥ 8.2 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `bcmath`)
- **Composer** ≥ 2.x
- **Node.js** ≥ 18.x & **npm**
- **MySQL** ≥ 8.0.16 atau **MariaDB** (disarankan MySQL 8.0/8.4 dengan engine InnoDB)
- **Git**

Untuk langkah detail khusus Windows (Laragon/XAMPP & PowerShell), lihat [docs/setup/INSTALL_WINDOWS.md](docs/setup/INSTALL_WINDOWS.md).

---

## Langkah Instalasi (Fresh Clone)

1. **Clone repository & masuk ke folder proyek:**
   ```powershell
   git clone https://github.com/AL-zam/Project-Laravel.git
   cd Project-Laravel
   ```

2. **Install dependensi PHP dan JavaScript:**
   ```powershell
   composer install
   npm install
   ```

3. **Siapkan file lingkungan `.env`:**
   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```
   Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan MySQL lokal kamu. **Jangan pernah meng-commit `.env` ke Git.**

4. **Buat database kosong di MySQL:**
   ```sql
   CREATE DATABASE IF NOT EXISTS sip_ib_multi_client
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```

5. **Jalankan migration dan seeder** *(setelah fondasi migration & seeder tersedia)*:
   ```powershell
   php artisan migrate --seed
   ```

   > **PERINGATAN PENTING:** Jangan menjalankan `php artisan migrate:fresh` pada database yang sudah berisi data penting/produksi karena perintah tersebut akan **menghapus seluruh tabel dan isinya**. Gunakan `migrate:fresh --seed` hanya pada database latihan/pengujian lokal.

---

## Menjalankan Aplikasi

Buka **2 terminal** di folder root proyek:

1. **Terminal 1 — Server Laravel:**
   ```powershell
   php artisan serve
   ```
2. **Terminal 2 — Asset bundler Vite (Tailwind/JS):**
   ```powershell
   npm run dev
   ```

Buka aplikasi di browser: `http://127.0.0.1:8000`

Untuk build produksi atau sebelum menjalankan automated test:
```powershell
npm run build
php artisan test
```

---

## Pemecahan Masalah Umum

- **Error `No application encryption key has been specified`**: jalankan `php artisan key:generate`.
- **Error koneksi database / `Unknown database 'sip_ib_multi_client'`**: pastikan service MySQL aktif dan database `sip_ib_multi_client` sudah dibuat.
- **Perubahan `.env` tidak langsung terbaca**: jalankan `php artisan config:clear`.
- **Tampilan CSS/JS tidak muncul**: pastikan `npm run dev` sedang berjalan atau jalankan `npm run build`.

---

## Struktur Dokumentasi Proyek

- [docs/setup/INSTALL_WINDOWS.md](docs/setup/INSTALL_WINDOWS.md) — Panduan instalasi khusus Windows
- [docs/FILE_OWNERSHIP.csv](docs/FILE_OWNERSHIP.csv) — Peta kepemilikan file proyek
- [docs/PEMBAGIAN_KERJA_O1_DAN_O3.md](docs/PEMBAGIAN_KERJA_O1_DAN_O3.md) — Pembagian kerja tim
