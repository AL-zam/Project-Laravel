# REQUIREMENT TEST MATRIX — SIP-IB

Dokumen ini memetakan kebutuhan sistem terhadap file pengujian yang tersedia. Keberadaan method test tidak otomatis berarti test telah lulus; status kelulusan dicatat pada TEST_RESULTS.md.

| No. | Area | Kebutuhan yang diuji | File Pengujian | Status Bukti |
|---|---|---|---|---|
| 1 | Autentikasi | Login Admin Client dan Admin Platform | Feature/Auth/LoginTest.php | Test tersedia |
| 2 | Autentikasi | Penolakan password salah dan akun/client nonaktif | Feature/Auth/LoginTest.php | Test tersedia |
| 3 | Autentikasi | Logout dan pengakhiran sesi | Feature/Auth/LogoutTest.php | Test tersedia |
| 4 | Registrasi | Registrasi client dan login otomatis | Feature/Auth/RegisterClientTest.php | Test tersedia |
| 5 | Registrasi | Penolakan email duplikat dan rollback transaksi | Feature/Auth/RegisterClientTest.php | Test tersedia |
| 6 | Otorisasi | Pembatasan akses berdasarkan role | Feature/Auth/RoleAuthorizationTest.php | Test tersedia |
| 7 | Akun | Pengubahan profil dan kata sandi | Feature/Client/AccountTest.php | Test tersedia |
| 8 | Platform | Daftar client dan pencarian | Feature/Platform/ClientListTest.php | Test tersedia |
| 9 | Platform | Perubahan status client dan audit log | Feature/Platform/ClientStatusTest.php | Test tersedia |
| 10 | Master Data | CRUD dan status kategori | Feature/Master/CategoryTest.php | Test tersedia |
| 11 | Master Data | CRUD dan status merek | Feature/Master/BrandTest.php | Test tersedia |
| 12 | Master Data | CRUD dan status satuan | Feature/Master/UnitTest.php | Test tersedia |
| 13 | Master Data | CRUD barang dan validasi kepemilikan | Feature/Master/ItemTest.php | Test tersedia |
| 14 | Master Data | Pencarian dan filter barang | Feature/Master/ItemSearchFilterTest.php | Test tersedia |
| 15 | Gudang | CRUD gudang dan isolasi kode per client | Feature/Inventory/WarehouseTest.php | Test tersedia |
| 16 | Isolasi Client | Konteks client dan Admin Platform | Unit/ClientContextTest.php | 4 tes lulus |
| 17 | Isolasi Client | Query tanpa konteks dan query berdasarkan client | Unit/ClientScopeTest.php | 2 tes lulus |
| 18 | Isolasi Client | Konteks dibersihkan setelah request | Unit/SetClientContextTest.php | Test tersedia |
| 19 | Audit | Pencatatan audit log dan larangan perubahan/penghapusan | Unit/Services/AuditLogServiceTest.php | Test tersedia |
| 20 | Laporan | Filter laporan stok, mutasi, dan transfer | Unit/Reports/ReportServicesTest.php | Test tersedia |
| 21 | Laporan | Laporan stok hanya menampilkan data client aktif | Feature/Reports/StockReportTest.php | Test tersedia |

## Catatan

- Status "Test tersedia" berarti method pengujian ditemukan dalam file, bukan bukti bahwa pengujian telah lulus.
- Pengujian feature isolasi lintas-client menyeluruh masih perlu dilengkapi dan diverifikasi.
- Pengujian mutasi stok dan stok opname perlu diperiksa kembali karena beberapa file belum terdeteksi memiliki method test.
- Hasil eksekusi aktual dicatat pada TEST_RESULTS.md.
