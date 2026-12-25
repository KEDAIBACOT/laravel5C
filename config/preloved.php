<?php

return [
    // Tawaran yang tidak dijawab selama sekian hari dibatalkan otomatis.
    'offer_expires_days' => 3,

    // Transaksi yang belum dibayar selama sekian jam dianggap gagal.
    'payment_expires_hours' => 48,

    // Barang yang dikirim dianggap diterima setelah sekian hari tanpa konfirmasi.
    'auto_receive_days' => 7,

    // Rekening platform yang menampung pembayaran. Ganti dengan rekening asli lewat .env.
    'bank' => [
        'name' => env('PRELOVED_BANK_NAME', 'Bank Contoh'),
        'number' => env('PRELOVED_BANK_NUMBER', '0000000000'),
        'holder' => env('PRELOVED_BANK_HOLDER', 'PRELOVED MARKET (demo)'),
    ],
];
