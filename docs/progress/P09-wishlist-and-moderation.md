# P09 - Wishlist dan Moderasi Laporan: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P09 - Wishlist dan Moderasi Laporan|
|**Status**|✅ Done|
|**Branch**|`feature/p09-wishlist-and-moderation`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Wishlist pembeli (`wishlists`, relasi banyak ke banyak)|✅|
|J2|Pengguna melaporkan barang yang melanggar (`product_reports`) dengan lima alasan|✅|
|J3|Halaman moderasi admin: sembunyikan barang atau tutup laporan|✅|
|J4|Barang tersembunyi hilang dari katalog dan tidak bisa ditawar; admin bisa menampilkannya lagi|✅|

## 2. Keputusan desain

- Barang tidak dihapus saat melanggar, hanya diberi `hidden_at`, sehingga riwayat transaksi tetap utuh dan keputusan bisa dibatalkan.
- Menyembunyikan barang membatalkan tawaran yang berjalan dan menutup semua laporan terbuka untuk barang itu.
- Satu orang hanya punya satu laporan terbuka per barang.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan test --filter=PrelovedModerationTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Pemblokiran akun penjual yang berulang kali melanggar.
