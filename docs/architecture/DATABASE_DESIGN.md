# DATABASE DESIGN — SIP-IB

## 1. Informasi Umum

- Nama proyek: SIP-IB (Sistem Informasi Pengelolaan Inventaris Barang)
- Database: sip_ib_multi_client
- Arsitektur: Multi-client dengan satu database
- Sumber struktur: ERD dan SQL dump sip_ib_multi_client.sql

## 2. Keputusan Desain Database

### 2.1 Tipe Data Quantity

Seluruh nilai quantity menggunakan DECIMAL(15,2), mengikuti struktur SQL dump yang telah disediakan.

Kolom yang menggunakan tipe ini meliputi:
- tb_items.min_stock
- tb_stock_balances.quantity
- tb_stock_transactions.quantity
- tb_stock_transactions.balance_after
- tb_stock_opname_details.system_quantity
- tb_stock_opname_details.physical_quantity
- tb_stock_opname_details.difference_quantity

Alasan: tipe desimal mendukung pencatatan jumlah barang yang memiliki nilai pecahan dan menjaga konsistensi perhitungan stok.

### 2.2 Stok Opname dalam Status Draf

Kolom physical_quantity pada tb_stock_opname_details diperbolehkan bernilai NULL selama proses stok opname masih berstatus draf.

Ketentuan:
- Baris yang belum diperiksa boleh memiliki physical_quantity NULL.
- Selisih stok dihitung menggunakan physical_quantity dikurangi system_quantity setelah pemeriksaan dilakukan.
- Stok opname hanya dapat dikonfirmasi apabila seluruh barang sudah diperiksa.
- Setelah dikonfirmasi, data pemeriksaan harus lengkap.

Alasan: sistem dapat menyimpan proses pemeriksaan secara bertahap tanpa memaksakan pengisian jumlah fisik sebelum pemeriksaan dilakukan.

Catatan implementasi:
Migration tb_stock_opname_details saat ini masih mendefinisikan physical_quantity sebagai NOT NULL. Migration perlu disesuaikan agar mendukung keputusan desain bahwa nilai tersebut boleh NULL selama draf.

### 2.3 Audit Log Admin Platform

Kolom client_id pada tb_audit_logs diisi menggunakan ID client yang terdampak oleh aktivitas Admin Platform.

Kolom user_id tetap berisi ID pengguna Admin Platform yang melakukan aktivitas tersebut.

Informasi aktivitas yang dicatat meliputi:
- user_id
- client_id
- action
- entity_type
- entity_id
- description
- old_value
- new_value
- ip_address
- created_at

Alasan: setiap aktivitas dapat ditelusuri berdasarkan pelaksana dan client yang terdampak tanpa membuat client fiktif.

### 2.4 Kolom Address pada tb_clients

Kolom address pada tb_clients tetap dipertahankan.

Tipe data yang digunakan adalah TEXT dan diperbolehkan NULL.

Alasan: kolom ini diperlukan untuk menyimpan informasi alamat client dan mendukung kebutuhan formulir registrasi.

### 2.5 Foreign Key Gabungan

Foreign key gabungan menggunakan pasangan kolom (client_id, foreign_id) untuk memastikan hubungan data tetap berada dalam client yang sama.

Keputusan implementasi awal:
- Foreign key gabungan tidak diwajibkan pada tahap awal.
- Kepemilikan data wajib diperiksa melalui service dan validasi aplikasi.
- Pengujian lintas-client wajib dilakukan untuk memastikan data antar-client tidak dapat diakses atau diubah secara tidak sah.
- Penerapan foreign key gabungan dapat dilakukan apabila disepakati dan didukung oleh struktur indeks database.

## 3. Prinsip Multi-Client

Sistem menggunakan satu database untuk beberapa client.

Ketentuan:
- Setiap tabel yang dimiliki client memiliki kolom client_id.
- Data antar-client harus terisolasi.
- ClientContext digunakan untuk mengetahui client pengguna yang sedang login.
- ClientScope membatasi query berdasarkan client_id.
- BelongsToClient mengatur kepemilikan data client.
- Validasi unique dan exists harus menyertakan kondisi client_id secara eksplisit.
- Admin Platform dengan client_id NULL tidak boleh mendapatkan akses lintas-client secara otomatis.

## 4. Aturan Integritas dan Riwayat

- Saldo stok disimpan berdasarkan pasangan item_id dan warehouse_id.
- Kombinasi item_id dan warehouse_id harus unik pada tb_stock_balances.
- Riwayat transaksi stok bersifat append-only.
- Audit log bersifat append-only.
- Data transaksi dan audit log tidak boleh diubah atau dihapus.
- Koreksi stok dilakukan melalui transaksi ADJUSTMENT baru.
- Saldo stok harus konsisten dengan akumulasi riwayat transaksi.

## 5. Urutan Migration

Migration dibuat dari tabel induk ke tabel anak dengan urutan:

1. tb_clients
2. tb_users
3. tb_categories
4. tb_brands
5. tb_units
6. tb_warehouses
7. tb_items
8. tb_stock_balances
9. tb_stock_transactions
10. tb_stock_opnames
11. tb_stock_opname_details
12. tb_audit_logs

Migration menjadi sumber utama struktur database agar skema dapat diterapkan secara konsisten pada seluruh lingkungan pengembangan.

## 6. Kesimpulan

Desain database SIP-IB menggunakan arsitektur multi-client dengan satu database. Integritas data dijaga melalui migration, relasi antartabel, validasi kepemilikan client, serta pencatatan riwayat yang bersifat append-only.

Seluruh implementasi database harus mengikuti keputusan desain ini dan kebutuhan sistem yang tercantum dalam SRS SIP-IB.

