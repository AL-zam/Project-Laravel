# DEMO SCENARIOS — SIP-IB

## 1. Persiapan Demo

Pastikan aplikasi Laravel dapat dijalankan, database sudah dimigrasikan, dan akun demo tersedia.

Akun demo menggunakan data seed lokal. Jangan menampilkan password asli pada dokumentasi atau presentasi.

## 2. Skenario Admin Platform

1. Buka halaman utama SIP-IB.
2. Login menggunakan akun Admin Platform.
3. Tampilkan dashboard Admin Platform.
4. Buka daftar client.
5. Cari client berdasarkan nama.
6. Tampilkan detail client.
7. Ubah status client melalui fitur yang tersedia.
8. Periksa pencatatan aktivitas pada audit log.
9. Pastikan client nonaktif tidak dapat mengakses area Admin Client.

Hasil yang diharapkan: Admin Platform dapat mengelola status client dan aktivitasnya tercatat.

## 3. Skenario Admin Client

1. Login menggunakan akun Admin Client dari client aktif.
2. Tampilkan dashboard client.
3. Buka data kategori, merek, satuan, dan barang.
4. Tampilkan pencarian dan filter barang.
5. Buka daftar gudang.
6. Tampilkan profil akun.
7. Perbarui profil jika diperlukan.

Hasil yang diharapkan: Admin Client dapat mengelola fitur sesuai hak akses client.

## 4. Skenario Isolasi Antar-Client

1. Login menggunakan Admin Client A.
2. Tampilkan data barang milik Client A.
3. Logout.
4. Login menggunakan Admin Client B.
5. Tampilkan data barang milik Client B.
6. Bandingkan hasilnya.
7. Pastikan data Client A tidak muncul pada akun Client B.

Hasil yang diharapkan: data masing-masing client terpisah.

## 5. Skenario Penolakan Akses

1. Buka route terproteksi tanpa login.
2. Pastikan aplikasi mengarahkan pengguna ke halaman login.
3. Login menggunakan Admin Client.
4. Coba akses route khusus Admin Platform.
5. Pastikan aplikasi menolak akses tersebut.
6. Uji akses client yang berstatus nonaktif.

Hasil yang diharapkan: pengguna hanya dapat mengakses fitur sesuai status dan role.

## 6. Skenario Laporan

1. Login sebagai Admin Client.
2. Buka halaman laporan stok.
3. Tampilkan ringkasan stok.
4. Gunakan filter yang tersedia.
5. Periksa bahwa laporan hanya memuat data client yang sedang login.

Hasil yang diharapkan: laporan sesuai konteks client.

## 7. Catatan Pelaksanaan

- Gunakan database demo dan data yang sudah disiapkan.
- Catat hasil aktual setiap skenario.
- Jangan menyatakan skenario berhasil sebelum dicoba.
- Simpan tangkapan layar sebagai bukti presentasi.
- Fitur yang belum selesai tidak boleh didemonstrasikan seolah-olah sudah berfungsi.
