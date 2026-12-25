# P08 - Chat dan Ulasan: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P08 - Chat dan Ulasan|
|**Status**|✅ Done|
|**Branch**|`feature/p08-chat-and-reviews`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Chat pembeli dan penjual per barang, dengan daftar percakapan dan jumlah pesan baru|✅|
|J2|Pesan baru muncul otomatis tiap 5 detik tanpa memuat ulang halaman|✅|
|J3|Ulasan bintang 1–5 setelah barang diterima, satu ulasan per transaksi|✅|
|J4|Rata-rata nilai penjual tampil di halaman barang dan profil penjual|✅|
|J5|Admin dapat menghapus ulasan yang melanggar|✅|

## 2. Keputusan desain

- Penjual hanya bisa menghubungi pembeli yang sudah bertanya atau menawar barang itu.
- Pengiriman pesan dibatasi 30 kali per menit untuk mencegah spam.
- Pembaruan chat memakai polling biasa, jadi tidak perlu server WebSocket.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan test --filter=PrelovedChatReviewTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Mengirim gambar di chat.
