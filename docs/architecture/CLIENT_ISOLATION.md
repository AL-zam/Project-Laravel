# CLIENT ISOLATION — SIP-IB

## 1. Tujuan

SIP-IB menggunakan satu database untuk beberapa client. Isolasi client bertujuan memastikan pengguna Admin Client hanya dapat mengakses data milik client yang sedang digunakan.

## 2. Komponen Isolasi

### 2.1 ClientContext

File: `app/Support/ClientContext.php`

ClientContext menyimpan konteks user dan client pada request berjalan.

Fungsi utama:
- `setUser()` menetapkan user dan mengambil relasi client miliknya.
- `setClient()` menetapkan client secara langsung.
- `client()` mengambil objek client aktif.
- `clientId()` mengambil ID client aktif.
- `isPlatformAdmin()` mengenali Admin Platform dengan client_id NULL.
- `clear()` membersihkan user dan client dari konteks.

### 2.2 ClientScope

File: `app/Scopes/ClientScope.php`

ClientScope merupakan global scope Eloquent yang membatasi query berdasarkan client_id dari ClientContext.

Aturan:
- Jika client_id tersedia, query dibatasi pada client tersebut.
- Jika client_id NULL, query diberi kondisi `1 = 0`, sehingga tidak menampilkan data client.

### 2.3 BelongsToClient

File: `app/Traits/BelongsToClient.php`

Trait ini:
- Memasang ClientScope pada model yang menggunakannya.
- Mengisi client_id dari ClientContext saat model dibuat apabila client_id belum ditentukan.
- Menyediakan relasi ke model Client.

Model yang sudah terverifikasi menggunakan trait ini:
- Item
- StockBalance

Model lain perlu diperiksa sebelum dinyatakan menggunakan mekanisme yang sama.

## 3. Middleware

Lokasi: `app/Http/Middleware/`

| Middleware | Tanggung jawab |
| --- | --- |
| EnsureUserIsActive | Menolak akun yang tidak aktif. |
| EnsureClientIsActive | Memastikan pengguna memiliki client dan client berstatus Aktif. |
| EnsureUserRole | Membatasi akses berdasarkan role pengguna. |
| SetClientContext | Mengatur ClientContext selama request dan membersihkannya setelah request selesai. |

SetClientContext menggunakan blok `finally` untuk memastikan konteks dibersihkan setelah proses request.

## 4. Registrasi Middleware

Alias middleware didaftarkan pada `bootstrap/app.php`:

- `user.active`
- `client.active`
- `role`
- `client.context`

Route Admin Client menggunakan autentikasi, pemeriksaan status user, pemeriksaan status client, pemeriksaan role, dan konteks client.

## 5. Aturan Keamanan

1. Data milik satu client tidak boleh terlihat oleh client lain.
2. Query model yang menggunakan ClientScope tanpa konteks client tidak menampilkan data.
3. Admin Platform dengan client_id NULL tidak otomatis memperoleh akses lintas-client melalui ClientScope.
4. Validasi relasi dan kepemilikan data tetap harus dilakukan pada proses penyimpanan dan perubahan data.
5. Pengujian akses lintas-client perlu dilakukan pada endpoint dan service yang mengelola data client.

## 6. Pengujian yang Sudah Terverifikasi

| Pengujian | Hasil |
| --- | --- |
| ClientContextTest | 4 tes lulus, 14 assertions |
| ClientScopeTest | 2 tes lulus, 3 assertions |
| ClientDataIsolationTest | Belum dapat dijalankan karena class test tidak ditemukan oleh PHPUnit |

Catatan: hasil unit test ClientScope dan ClientContext belum membuktikan seluruh endpoint aman dari akses lintas-client. Pengujian feature keamanan masih diperlukan.

## 7. Catatan Pengembangan

Setiap model yang menyimpan data milik client harus menerapkan mekanisme isolasi yang sesuai. Service, controller, validasi, dan relasi antartabel juga harus memastikan ID data yang digunakan memang dimiliki client aktif.
