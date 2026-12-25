# P07 - Bukti Transfer dan Pengiriman: PRELOVED MARKET

|||
|-|-|
|**Nama**|Muhammad Ridho Jan Muhani|
|**NPM**|2410010567|
|**Kelas**|5C TI Reg BJB|
|**Mata Kuliah**|PBO2 (Laravel)|
|**Fase**|P07 - Bukti Transfer dan Pengiriman|
|**Status**|✅ Done|
|**Branch**|`feature/p07-payment-and-shipping`|

## 1. Yang dikerjakan

|Kode|Pekerjaan|Status|
|-|-|-|
|J1|Pembeli mengisi alamat dan mengunggah bukti transfer ke penyimpanan privat|✅|
|J2|Admin menyetujui atau menolak bukti dengan alasan; pembeli dapat mengunggah ulang|✅|
|J3|Penjual mencatat kurir dan nomor resi, pembeli mengonfirmasi barang diterima|✅|
|J4|Refund oleh admin sebelum barang diterima|✅|
|J5|Scheduler `preloved:complete-shipments`: selesai otomatis setelah 7 hari|✅|

## 2. Keputusan desain

- Platform menjadi penampung dana: pembeli membayar ke rekening platform, bukan langsung ke penjual.
- Enum `payment_status` dari P01 tidak diubah. Tahap yang lebih rinci diturunkan oleh `Transaction::stage()` dari kolom bukti dan pengiriman.
- Bukti transfer hanya bisa dibuka oleh pembeli dan admin.
- Transaksi yang sudah punya bukti tidak bisa dibatalkan sepihak dan tidak digagalkan scheduler.

## 3. Cara verifikasi

```bash
php artisan migrate:fresh --seed
php artisan test --filter=PrelovedPaymentTest
```

> `migrate:fresh` menghapus seluruh isi database pada `.env`. Pakai database khusus proyek ini.

## 4. Belum dikerjakan

- Rekening di `.env.example` masih contoh. Ganti `PRELOVED_BANK_*` sebelum dipakai.
- Refund dicatat di sistem, tetapi transfernya dilakukan manual oleh admin.
