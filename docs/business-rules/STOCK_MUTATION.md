# Aturan Bisnis Mutasi Stok — SIP-IB

Dokumen ini menetapkan aturan inti untuk seluruh perubahan stok pada aplikasi SIP-IB agar konsisten dengan SRS-SIPIB-MT-001 (FR-WHS-02, FR-INV-01 sampai FR-INV-05, NFR-MT-01 sampai NFR-MT-08).

## 1. Prinsip Dasar
1. **Stok per pasangan Barang dan Gudang:** Saldo stok disimpan di `tb_stock_balances` dengan kunci unik `(item_id, warehouse_id)` dan selalu terikat `client_id`.
2. **Stok tidak boleh negatif:** Transaksi `OUT`, `TRANSFER_OUT`, dan `ADJUSTMENT` pengurangan wajib menolak operasi jika saldo akhir kurang dari `0.00`.
3. **Riwayat bersifat append-only:** Setiap perubahan saldo wajib menghasilkan baris baru di `tb_stock_transactions`. Riwayat tidak boleh diubah (`UPDATE`) maupun dihapus (`DELETE`). Koreksi hanya dilakukan lewat transaksi `ADJUSTMENT` baru.
4. **Atomik dan aman dari race condition:** Semua mutasi dijalankan di dalam `DB::transaction()` dengan penguncian baris saldo menggunakan `lockForUpdate()`.
5. **Satu pintu mutasi:** Semua mutasi stok melalui `App\Services\Inventory\StockMovementService` agar pengecekan kepemilikan client, status aktif barang/gudang, saldo, pencatatan riwayat, dan audit log tidak pernah terlewat.
6. **Presisi desimal:** Seluruh kuantitas menggunakan 2 angka di belakang koma (`DECIMAL(15,2)`). Perbandingan dan penjumlahan dilakukan dengan pembulatan terkontrol 2 desimal.

## 2. Validasi Kepemilikan dan Status
- `client_id` selalu diambil dari `ClientContext` (sesi pengguna), bukan dari input form.
- Barang (`tb_items`) harus milik client aktif dan berstatus `'Aktif'`.
- Gudang (`tb_warehouses`) harus milik client aktif dan berstatus `'Aktif'`.
- Validasi `exists` di Form Request wajib menambahkan filter `where('client_id', $clientId)` karena query builder validasi tidak terkena `ClientScope`.

## 3. Aturan Jenis Transaksi
- **Stok Awal (`OPENING`):**
  - Hanya boleh dilakukan satu kali untuk setiap pasangan `(item_id, warehouse_id)` pada client yang sama.
  - Kuantitas boleh `>= 0` (tidak negatif).
  - Jika stok awal sudah pernah dicatat untuk pasangan barang-gudang tersebut, sistem menolak dan mengarahkan ke Penyesuaian Stok (`ADJUSTMENT`).
- **Barang Masuk (`IN`):**
  - Kuantitas harus `> 0`.
  - Wajib menyertakan sumber barang (`source`) dan keperluan (`purpose`).
  - Menambah saldo pada gudang tujuan.
- **Barang Keluar (`OUT`):**
  - Kuantitas harus `> 0`.
  - Wajib menyertakan tujuan/penerima (`destination`) dan keperluan (`purpose`).
  - Mengecek saldo setelah `lockForUpdate()`; tolak jika `quantity > saldo`.
- **Penyesuaian Stok (`ADJUSTMENT`):**
  - Wajib menyertakan alasan penyesuaian (`purpose` / `note`).
  - Nilai `quantity` pada transaksi menyimpan selisih bertanda (`stok aktual - stok sistem`): positif jika menambah stok, negatif jika mengurangi stok.
  - Tidak boleh menghasilkan saldo akhir negatif, dan selisih tidak boleh `0`.

## 4. Pencegahan Double-Submit & Kode Referensi
- Setiap form transaksi stok membawa token sekali pakai (`submission_token`) yang diverifikasi dan langsung dihapus di server saat request diproses.
- Kode referensi unik per client dibangkitkan otomatis dengan pola `<PREFIX>-<YYYYMMDD>-<URUT>` (contoh: `OPEN-20261216-0001`, `IN-20261216-0001`, `OUT-20261216-0001`, `TRF-20261216-0001`, `ADJ-20261216-0001`).

## 5. Daftar Skenario Uji Wajib
- Kuantitas `0` atau negatif ditolak pada Barang Masuk, Barang Keluar, dan Transfer.
- Kuantitas pecahan 2 desimal (misal `2.50`) tersimpan dan terhitung akurat.
- Barang Keluar melebihi saldo ditolak dan saldo tidak berubah.
- Barang atau gudang berstatus `'Nonaktif'` ditolak untuk transaksi baru.
- Barang atau gudang milik client lain ditolak (validasi 422 / isolasi 404).
- Submit ganda dengan token yang sama ditolak di server.
- Kegagalan di tengah transaksi membatalkan perubahan saldo maupun riwayat (rollback penuh).
- Total akumulasi riwayat transaksi pada pasangan `(item_id, warehouse_id)` selalu sama dengan `tb_stock_balances.quantity`.