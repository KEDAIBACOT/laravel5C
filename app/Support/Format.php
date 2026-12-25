<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Satu tempat untuk format rupiah, tanggal, serta label dan warna status.
 */
class Format
{
    private const LABELS = [
        'like_new' => ['Seperti baru', 'success'],
        'good' => ['Baik', 'primary'],
        'fair' => ['Cukup', 'secondary'],
        'available' => ['Tersedia', 'success'],
        'reserved' => ['Dipesan', 'warning'],
        'sold' => ['Terjual', 'secondary'],
        'pending' => ['Menunggu jawaban', 'warning'],
        'countered' => ['Dibalas', 'info'],
        'accepted' => ['Disetujui', 'success'],
        'rejected' => ['Ditolak', 'danger'],
        'cancelled' => ['Dibatalkan', 'secondary'],
        'unpaid' => ['Belum dibayar', 'warning'],
        'paid' => ['Lunas', 'success'],
        'failed' => ['Gagal', 'danger'],
        'refunded' => ['Dana dikembalikan', 'info'],
        'waiting_verification' => ['Menunggu verifikasi', 'info'],
        'to_ship' => ['Perlu dikirim', 'primary'],
        'shipped' => ['Dikirim', 'info'],
        'completed' => ['Selesai', 'success'],
        'requested' => ['Diproses', 'warning'],
        'transferred' => ['Sudah ditransfer', 'success'],
        'declined' => ['Ditolak', 'danger'],
        'open' => ['Perlu diperiksa', 'warning'],
        'upheld' => ['Terbukti', 'danger'],
        'dismissed' => ['Tidak terbukti', 'secondary'],
        'prohibited' => ['Barang terlarang', 'danger'],
        'counterfeit' => ['Barang palsu', 'danger'],
        'misleading' => ['Deskripsi menyesatkan', 'warning'],
        'spam' => ['Spam', 'secondary'],
        'other' => ['Lainnya', 'secondary'],
        'admin' => ['Admin', 'danger'],
        'owner' => ['Penjual', 'primary'],
        'customer' => ['Pembeli', 'success'],
        'transfer_bank' => ['Transfer bank', 'secondary'],
    ];

    public static function rupiah(int|float|string|null $amount): string
    {
        $amount = (float) $amount;

        return ($amount < 0 ? '-' : '').'Rp'.number_format(abs($amount), 0, ',', '.');
    }

    public static function date(?CarbonInterface $date, bool $withTime = false): string
    {
        return $date?->translatedFormat($withTime ? 'j M Y, H.i' : 'j F Y') ?? '-';
    }

    public static function label(?string $value): string
    {
        return self::LABELS[$value][0] ?? ucfirst(str_replace('_', ' ', (string) $value));
    }

    public static function color(?string $value): string
    {
        return self::LABELS[$value][1] ?? 'secondary';
    }
}
