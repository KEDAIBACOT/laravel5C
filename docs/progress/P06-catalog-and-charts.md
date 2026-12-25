# P06 - Katalog Publik dan Grafik Dashboard: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P06 - Katalog Publik dan Grafik Dashboard|
|**Status**|✅ Done|
|**Branch**|`feature/p06-catalog-and-charts`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Katalog publik (`/`) dengan pencarian, kategori, kondisi, rentang harga, dan urutan|✅|
|J2|Halaman barang (`/barang/{id}`) dengan galeri foto, form tawaran, dan barang serupa|✅|
|J3|Profil penjual (`/penjual/{id}`): barang aktif, jumlah terjual, nilai, dan ulasan|✅|
|J4|Grafik penjualan enam bulan dan barang terjual per kategori, sesuai peran pengguna|✅|

## 2. Keputusan desain

- Tamu yang menekan tombol tawar diarahkan ke login, lalu kembali ke barang yang sama.
- Pengelompokan per bulan dihitung di PHP (`SalesStatistics`), sehingga hasilnya sama di MySQL dan SQLite.
- Hanya transaksi lunas yang masuk grafik; transaksi refund tidak dihitung.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan serve
php artisan test --filter=PrelovedCatalogTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Bukti transfer dan pengiriman (fase P07).
