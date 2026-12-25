# P11 - Notifikasi, Peringatan Harga, dan Dokumentasi: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P11 - Notifikasi, Peringatan Harga, dan Dokumentasi|
|**Status**|✅ Done|
|**Branch**|`feature/p11-notifications`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Notifikasi dalam aplikasi untuk setiap langkah tawaran, pembayaran, pengiriman, dan pencairan|✅|
|J2|Lonceng dengan jumlah belum dibaca; menekan notifikasi membuka halaman terkait|✅|
|J3|Pemberitahuan harga turun untuk pembeli yang menyimpan barang di wishlist|✅|
|J4|Notifikasi untuk tawaran kedaluwarsa dan barang yang disembunyikan admin|✅|
|J5|README: fitur, cara menjalankan, akun demo, dan tautan laporan tiap fase|✅|
|J6|Pembaruan paket yang punya celah keamanan (Laravel 13.49, Symfony 8.2, Guzzle 8.8)|✅|

## 2. Keputusan desain

- Semua kalimat dan penerima notifikasi dikumpulkan di `App\Services\Notifier`.
- Notifikasi dibuat di dalam transaksi database yang sama dengan perubahannya, jadi tidak ada notifikasi untuk tindakan yang gagal.
- Notifikasi hanya bisa dibuka oleh pemiliknya.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan test
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Notifikasi lewat email atau WhatsApp.
