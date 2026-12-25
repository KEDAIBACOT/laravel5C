<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# laravel 5C/D

## Student Informatian

- Nama  : Muhammad Ridho Jan Muhani
- NPM   : 2410010567
- Kelas : 5C TI Reg BJB

## PRELOVED MARKET

Marketplace barang bekas dengan banyak penjual. Harga setiap barang bisa ditawar.

Alur utama: **cari → tawar → disetujui → bayar → kirim → terima → ulasan → pencairan dana**

| Peran | Yang bisa dilakukan |
|---|---|
| Pembeli | Mencari dan menyimpan barang, menawar, chat, membayar, menerima barang, memberi ulasan |
| Penjual | Mengelola barang, menjawab tawaran, mengirim barang, melihat laporan, mencairkan saldo |
| Admin | Memeriksa bukti transfer, moderasi laporan, kategori, pengguna, pencairan dana |

### Menjalankan proyek

Perlu PHP 8.4.1 atau lebih baru, Composer, dan MySQL. Buat database kosong bernama `db_preloved_market`, lalu:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

`migrate:fresh` menghapus seluruh isi database pada `.env`. Tugas terjadwal dijalankan dengan `php artisan schedule:work`, dan test dengan `php artisan test`.

### Akun demo

Semua akun memakai kata sandi `password`. Akun ini hanya untuk komputer lokal.

| Peran | Email |
|---|---|
| Admin | `admin@preloved.test` |
| Penjual | `siti@preloved.test`, `budi@preloved.test`, `dewi@preloved.test` |
| Pembeli | `andi@preloved.test`, `rina@preloved.test`, `fajar@preloved.test` |

### Laporan progres

| Assignment | Laporan |
|---|---|
| 1 | [P01: Database Design](docs/progress/P01-database-design.md) |
| 2 | [P02: Migration, Model, dan Seeder](docs/progress/P02-application.md) |
| 3 | [P03: Tampilan dengan AdminLTE](docs/progress/P03-ui.md) |
| 4 | [P04: CRUD dan Alur Tawar-Menawar](docs/progress/P04-crud.md) |
| 5 | [P05: Login, Hak Akses, Laporan PDF, dan Scheduler](docs/progress/P05-auth-reports-scheduler.md) |
| 6 | [P06: Katalog Publik dan Grafik Dashboard](docs/progress/P06-catalog-and-charts.md) |
| 7 | [P07: Bukti Transfer dan Pengiriman](docs/progress/P07-payment-and-shipping.md) |
| 8 | [P08: Chat dan Ulasan](docs/progress/P08-chat-and-reviews.md) |
| 9 | [P09: Wishlist dan Moderasi Laporan](docs/progress/P09-wishlist-and-moderation.md) |
| 10 | [P10: Komisi Platform dan Pencairan Dana](docs/progress/P10-commission-and-payouts.md) |
| 11 | [P11: Notifikasi, Peringatan Harga, dan Dokumentasi](docs/progress/P11-notifications.md) |

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
