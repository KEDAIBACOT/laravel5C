# P10 - Komisi Platform dan Pencairan Dana: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P10 - Komisi Platform dan Pencairan Dana|
|**Status**|✅ Done|
|**Branch**|`feature/p10-commission-and-payouts`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Komisi 5% dicatat pada setiap transaksi|✅|
|J2|Saldo penjual, rekening tujuan (`bank_accounts`), dan permintaan pencairan (`payouts`)|✅|
|J3|Halaman admin: komisi platform, saldo per penjual, tandai ditransfer atau tolak|✅|
|J4|Unduhan CSV untuk transaksi dan pencairan|✅|

## 2. Keputusan desain

- Saldo hanya bisa dicairkan setelah barang diterima. Dana dari transaksi yang masih berjalan ditampilkan sebagai dana tertahan.
- Nilai komisi disimpan di transaksi, jadi perubahan tarif tidak mengubah transaksi lama.
- Permintaan pencairan mengunci baris penjual (`lockForUpdate()`), sehingga dua permintaan bersamaan tidak bisa melebihi saldo.
- Isi CSV yang diawali `=`, `+`, `-`, atau `@` diberi tanda petik supaya tidak dijalankan sebagai rumus oleh Excel.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan test --filter=PrelovedPayoutTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Transfer ke rekening penjual dilakukan manual oleh admin, belum terhubung ke bank.
