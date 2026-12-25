# P02 - Migration, Model, dan Seeder: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P02 - Migration, Model, dan Seeder|
|**Status**|✅ Done|
|**Branch**|`feature/p02-application`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|8 migration sesuai ERD P01: `role`/`phone` pada `users`, `categories`, `products`, `product_images`, `offers`, `transactions`, `messages`, `reviews`|✅|
|J2|Model Eloquent dengan 16 relasi P01, termasuk relasi `offers` ke dirinya sendiri|✅|
|J3|`OfferService`: ajukan, balas, setujui, tolak, batalkan tawaran|✅|
|J4|`TransactionService`: lunas, gagal, refund, beserta status barang|✅|
|J5|Factory dan seeder: 5 kategori, 7 akun demo, riwayat penjualan 6 bulan|✅|

## 2. Keputusan desain

- Pengirim tawaran tidak perlu kolom baru: tawaran pertama selalu dari customer, lalu setiap balasan bergantian (`Offer::isFromOwner()`).
- Menyetujui tawaran berjalan dalam satu transaksi database dengan `lockForUpdate()`, sehingga satu barang tidak bisa terjual dua kali.
- Saat satu tawaran disetujui, tawaran lain yang masih `pending` untuk barang itu otomatis `rejected`.
- Barang yang sudah punya transaksi tidak bisa dihapus (*restrict*); gambar dan pesan ikut terhapus (*cascade*).

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan test --filter=PrelovedRelationshipTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Tampilan aplikasi (fase P03).
