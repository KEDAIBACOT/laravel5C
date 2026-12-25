# P04 - CRUD dan Alur Tawar-Menawar: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P04 - CRUD dan Alur Tawar-Menawar|
|**Status**|✅ Done|
|**Branch**|`feature/p04-crud`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|CRUD kategori dengan slug otomatis dan unik|✅|
|J2|CRUD barang dengan 1–5 foto dan satu foto utama|✅|
|J3|Tawaran: ajukan, balas, setujui, tolak, batalkan|✅|
|J4|Transaksi: catat lunas, batalkan, kembalikan dana|✅|
|J5|Pesan validasi Bahasa Indonesia dan dialog konfirmasi sebelum tindakan penting|✅|

## 2. Keputusan desain

- Barang hanya bisa diubah selama statusnya `available`, supaya kesepakatan yang sudah berjalan tidak berubah.
- Kategori yang masih berisi barang dan barang yang sudah punya transaksi tidak bisa dihapus.
- Foto divalidasi (JPG, PNG, WebP, maksimal 2 MB) dan berkasnya ikut dihapus dari disk saat barang dihapus.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan test --filter=PrelovedCrudTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Login dan hak akses (fase P05). Penjual dan pembeli masih dipilih lewat combobox.
