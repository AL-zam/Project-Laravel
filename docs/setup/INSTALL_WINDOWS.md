# Panduan Instalasi SIP-IB di Windows

Panduan ini disusun untuk menjalankan proyek **SIP-IB** pada Windows 10/11 menggunakan PowerShell serta Laragon atau XAMPP.

---

## 1. Prasyarat

Pastikan perangkat berikut sudah terpasang dan dapat dipanggil dari PowerShell:

```powershell
php -v
composer -V
node -v
npm -v
git --version
```

- **PHP** ≥ 8.2 (bawaan Laragon/XAMPP/PHP Windows)
- **Composer** ≥ 2.x
- **Node.js** ≥ 18.x & **npm**
- **MySQL 8.0/8.4** (melalui Laragon, XAMPP, atau MySQL Installer)

---

## 2. Clone & Instalasi Dependensi

```powershell
git clone https://github.com/AL-zam/Project-Laravel.git
cd Project-Laravel
composer install
npm install
```

---

## 3. Konfigurasi `.env`

1. Salin template lingkungan:
   ```powershell
   Copy-Item .env.example .env
   ```
2. Buat kunci enkripsi aplikasi:
   ```powershell
   php artisan key:generate
   ```
3. Pastikan konfigurasi kunci di `.env` bersih (tanpa duplikat baris):
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=sip_ib_multi_client`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` *(isi jika MySQL lokal memakai password)*
   - `SESSION_DRIVER=file`
   - `CACHE_STORE=file`
   - `QUEUE_CONNECTION=sync`
   - `APP_LOCALE=id`

> **Catatan keamanan:** File `.env` sudah masuk `.gitignore` dan **tidak boleh** di-commit ke Git.

---

## 4. Siapkan Database MySQL

1. Jalankan service **MySQL** (dari Laragon/XAMPP Control Panel atau Services Windows).
2. Buka phpMyAdmin / MySQL Workbench / DBeaver, lalu buat database:
   ```sql
   CREATE DATABASE IF NOT EXISTS sip_ib_multi_client
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```
3. Jalankan migration & seeder (setelah migration tersedia):
   ```powershell
   php artisan migrate --seed
   ```

> **Peringatan:** Jangan jalankan `php artisan migrate:fresh` pada database yang datanya ingin dipertahankan karena seluruh tabel akan dihapus dan dibuat ulang.

---

## 5. Menjalankan Aplikasi di Windows

Gunakan dua jendela PowerShell di root folder `Project-Laravel`:

- **PowerShell 1:**
  ```powershell
  php artisan serve
  ```
- **PowerShell 2:**
  ```powershell
  npm run dev
  ```

Akses melalui browser di `http://127.0.0.1:8000`.

---

## 6. Troubleshooting Umum di Windows

| Gejala | Penyebab Umum | Solusi |
| --- | --- | --- |
| `php` / `composer` tidak dikenali | Belum masuk PATH Windows | Tambahkan folder PHP (mis. `C:\laragon\bin\php\php-8.x`) ke Environment Variables → `Path`, lalu buka ulang PowerShell. |
| `SQLSTATE[HY000] [2002]` | Service MySQL belum berjalan | Nyalakan MySQL di Laragon/XAMPP, cek port `3306`. |
| `Vite manifest not found` | Asset frontend belum di-build | Jalankan `npm run dev` (saat development) atau `npm run build` (sebelum test/demo). |
| Konfigurasi `.env` tidak berubah | Cache config masih aktif | Jalankan `php artisan config:clear` lalu restart `php artisan serve`. |
| `ExecutionPolicy` error saat menjalankan script `.ps1` | Kebijakan PowerShell default | Jalankan dengan `powershell -ExecutionPolicy Bypass -File .\nama-script.ps1`. |
