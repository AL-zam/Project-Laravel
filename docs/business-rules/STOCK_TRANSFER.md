# Aturan Bisnis Transfer Antar-Gudang — SIP-IB

Dokumen ini menetapkan aturan bisnis untuk FR-INV-04 (Pemindahan Barang Antar-Gudang) dan TC-18.

## 1. Syarat Transfer
1. Gudang asal (`from_warehouse_id`) dan gudang tujuan (`to_warehouse_id`) harus berbeda.
2. Kedua gudang dan barang harus milik client aktif yang sama dan seluruhnya berstatus `'Aktif'`.
3. Kuantitas transfer harus lebih besar dari `0`.
4. Saldo barang pada gudang asal harus mencukupi (`saldo_asal >= quantity`).

## 2. Mekanisme Atomik & Pencegahan Deadlock
1. Seluruh operasi berjalan dalam satu `DB::transaction()`.
2. Penguncian baris saldo (`lockForUpdate()`) pada kedua gudang dilakukan dengan urutan `warehouse_id` menaik (`min(asal, tujuan)` dulu, baru `max(asal, tujuan)`) untuk mencegah *deadlock* ketika ada dua transfer berlawanan arah secara bersamaan.
3. Sistem menghasilkan satu `reference_code` yang sama (pola `TRF-YYYYMMDD-XXXX`) untuk dua catatan riwayat:
   - `TRANSFER_OUT` pada gudang asal (mengurangi saldo asal).
   - `TRANSFER_IN` pada gudang tujuan (menambah saldo tujuan).
4. Jika salah satu sisi gagal, seluruh transaksi dibatalkan (rollback) sehingga total stok client tetap seimbang — tidak ada stok hilang atau ganda.

## 3. Pencatatan Audit & Riwayat
- Kolom `source` mencatat nama gudang asal, `destination` mencatat nama gudang tujuan.
- Setiap transfer dicatat pada `tb_audit_logs` melalui `App\Services\AuditLogService`.