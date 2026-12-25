# P03 - Tampilan dengan AdminLTE: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P03 - Tampilan dengan AdminLTE|
|**Status**|✅ Done|
|**Branch**|`feature/p03-ui`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Layout AdminLTE 4 yang dipecah per komponen (head, nav, sidebar, footer, scripts), tema terang dan gelap|✅|
|J2|`App\Support\Format`: rupiah, tanggal, dan label status di satu tempat|✅|
|J3|Dashboard: ringkasan, tawaran yang menunggu, transaksi terbaru|✅|
|J4|Daftar barang, kategori, tawaran, transaksi, dan ulasan dengan pencarian, filter, dan halaman|✅|
|J5|Halaman detail barang, transaksi, dan riwayat negosiasi|✅|

## 2. Keputusan desain

- AdminLTE, Bootstrap, dan ikon disimpan di `public/dist`, sehingga aplikasi tetap tampil tanpa internet dan tanpa `npm run build`.
- Teks antarmuka memakai Bahasa Indonesia dan zona waktu WITA (`Asia/Makassar`).

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan serve
php artisan test --filter=PrelovedUiTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Form tambah, ubah, dan hapus (fase P04).
- Login (fase P05). Semua halaman masih terbuka.
