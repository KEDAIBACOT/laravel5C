# P05 - Login, Hak Akses, Laporan PDF, dan Scheduler: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P05 - Login, Hak Akses, Laporan PDF, dan Scheduler|
|**Status**|✅ Done|
|**Branch**|`feature/p05-auth-reports-scheduler`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Login dengan batas percobaan, pendaftaran penjual/pembeli, profil, ganti kata sandi|✅|
|J2|Middleware `role`, policy, dan scope `visibleTo()`; kelola pengguna khusus admin|✅|
|J3|PDF: laporan transaksi per periode, laporan barang, invoice|✅|
|J4|Scheduler: `preloved:expire-offers` (tiap jam) dan `preloved:expire-transactions` (tiap 15 menit)|✅|

## 2. Keputusan desain

- Tawaran hanya bisa dijawab oleh pihak yang sedang mendapat giliran, dan hanya pengirimnya yang bisa menariknya. Aturan ini ada di `OfferPolicy`, bukan sekadar tombol yang disembunyikan.
- Pendaftaran hanya menerima peran penjual atau pembeli. Admin dibuat lewat seeder atau oleh admin lain.
- PDF memakai `barryvdh/laravel-dompdf`, bukan `spipu/html2pdf` seperti di materi, karena Composer menolak dependensi `tecnickcom/tcpdf` 6.11 yang punya celah keamanan terbuka.
- Batas waktu tawaran (3 hari) dan pembayaran (48 jam) diatur di `config/preloved.php`.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan schedule:list
php artisan test --filter=PrelovedAuthReportTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Katalog yang bisa dilihat tanpa login (fase P06).
- Reset kata sandi lewat email.
