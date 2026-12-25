<?php

return [
    // Tawaran yang tidak dijawab selama sekian hari dibatalkan otomatis.
    'offer_expires_days' => 3,

    // Transaksi yang belum dibayar selama sekian jam dianggap gagal.
    'payment_expires_hours' => 48,

    // Barang yang dikirim dianggap diterima setelah sekian hari tanpa konfirmasi.
    'auto_receive_days' => 7,

    // Komisi platform dalam persen dari harga akhir.
    'commission_percent' => env('PRELOVED_COMMISSION_PERCENT', 5),

    // Pencairan dana minimal, dalam rupiah.
    'min_payout' => 10000,

    // Rekening platform yang menampung pembayaran. Ganti dengan rekening asli lewat .env.
    'bank' => [
        'name' => env('PRELOVED_BANK_NAME', 'Bank Contoh'),
        'number' => env('PRELOVED_BANK_NUMBER', '0000000000'),
        'holder' => env('PRELOVED_BANK_HOLDER', 'PRELOVED MARKET (demo)'),
    ],
];
