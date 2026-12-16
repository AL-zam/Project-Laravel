# Aturan Bisnis Stock Opname — SIP-IB

Dokumen ini menetapkan aturan bisnis untuk FR-INV-06 (Stock Opname Sederhana) dan TC-20.

## 1. Siklus Status Opname
Header opname (`tb_stock_opnames`) memiliki tiga status:
- `draft`: Opname sedang dalam proses penghitungan fisik. Belum mengubah saldo stok.
- `confirmed`: Opname sudah dikonfirmasi. Selisih telah dibukukan sebagai transaksi `ADJUSTMENT` dan data tidak bisa diubah atau dikonfirmasi ulang.
- `cancelled`: Opname dibatalkan. Tidak ada perubahan saldo maupun transaksi `ADJUSTMENT`.

## 2. Detail Pemeriksaan & Status Barang
Setiap baris pada `tb_stock_opname_details` menyimpan:
- `system_quantity`: Salinan saldo sistem barang pada gudang terkait saat opname dibuat.
- `physical_quantity`: Jumlah hasil hitung fisik. Diperbolehkan `NULL` selama status masih `Belum Dicek` (draf).
- `difference_quantity`: `physical_quantity - system_quantity` (disimpan `0.00` saat `physical_quantity` masih `NULL` agar sesuai constraint `NOT NULL` database).
- `status_barang`:
  - `Belum Dicek`: `physical_quantity === null`
  - `Sesuai`: `physical_quantity === system_quantity` (selisih `0`)
  - `Lebih`: `physical_quantity > system_quantity` (selisih positif)
  - `Kurang`: `physical_quantity < system_quantity` (selisih negatif)

## 3. Aturan Konfirmasi & Pembatalan
1. Konfirmasi hanya diperbolehkan jika status header masih `draft` (diperiksa ulang setelah `lockForUpdate()` pada baris header agar konfirmasi ganda tidak membuat `ADJUSTMENT` dobel).
2. Seluruh baris detail wajib sudah diperiksa (`physical_quantity` tidak boleh ada yang `NULL`).
3. Untuk setiap detail yang memiliki selisih tidak sama dengan `0`, sistem membuat transaksi `ADJUSTMENT` lewat `StockMovementService` dengan referensi kode opname di dalam satu `DB::transaction()`.
4. Pembatalan hanya diperbolehkan saat status masih `draft` dan tidak menyentuh saldo stok.