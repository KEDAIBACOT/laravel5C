<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PayoutService;
use Illuminate\Database\Seeder;

/**
 * Data demo: barang aktif, negosiasi berjalan, dan riwayat penjualan enam bulan.
 */
class PrelovedSeeder extends Seeder
{
    public function run(): void
    {
        $owners = User::where('role', 'owner')->orderBy('id')->get();
        $customers = User::where('role', 'customer')->orderBy('id')->get();
        $categories = Category::pluck('id', 'slug');

        // [kategori, nama, harga, kondisi, deskripsi]
        $active = [
            ['elektronik', 'Laptop ThinkPad X260', 2850000, 'good', 'RAM 8 GB, SSD 256 GB, baterai tahan sekitar 3 jam. Lecet halus di bagian tutup.'],
            ['elektronik', 'Kipas Angin Berdiri Cosmos', 175000, 'fair', 'Berfungsi normal di tiga kecepatan, penutup depan sedikit penyok.'],
            ['elektronik', 'Mouse Logitech M331', 120000, 'like_new', 'Baru dipakai dua minggu, lengkap dengan kotak.'],
            ['fashion', 'Jaket Denim Pria Ukuran L', 150000, 'good', 'Warna biru tua, tidak ada noda, kancing lengkap.'],
            ['fashion', 'Sepatu Lari Ukuran 42', 320000, 'like_new', 'Dipakai tiga kali, sol masih tebal.'],
            ['fashion', 'Tas Ransel Eiger 25L', 210000, 'fair', 'Resleting utama sudah diganti baru, warna agak pudar.'],
            ['buku', 'Buku Pemrograman Berorientasi Objek', 65000, 'good', 'Ada sedikit coretan pensil di bab pertama.'],
            ['buku', 'Paket Novel Tere Liye (4 buku)', 180000, 'like_new', 'Dijual satu paket, disampul plastik.'],
            ['furnitur', 'Meja Belajar Lipat', 95000, 'good', 'Cocok untuk kamar kos, kaki meja kokoh.'],
            ['furnitur', 'Rak Buku Kayu 5 Tingkat', 275000, 'fair', 'Kayu jati belanda, perlu dicat ulang.'],
            ['lainnya', 'Raket Badminton Yonex', 230000, 'good', 'Senar baru diganti, bonus tas raket.'],
            ['lainnya', 'Gitar Akustik Yamaha F310', 850000, 'good', 'Suara nyaring, bonus kapo dan pick.'],
        ];

        $products = collect($active)->map(fn ($p, $i) => $this->product($p, $owners[$i % 3], $categories, 'available', now()->subDays(20 - $i)));

        // Negosiasi yang masih berjalan, termasuk penawaran balik dari penjual.
        Offer::create(['product_id' => $products[0]->id, 'customer_id' => $customers[0]->id, 'offered_price' => 2500000, 'message' => 'Bisa 2,5 juta, Kak? Saya ambil hari ini.']);
        Offer::create(['product_id' => $products[0]->id, 'customer_id' => $customers[1]->id, 'offered_price' => 2600000, 'message' => 'Minat, apakah masih bisa kurang?']);
        $first = Offer::create(['product_id' => $products[4]->id, 'customer_id' => $customers[2]->id, 'offered_price' => 250000, 'message' => 'Boleh 250 ribu?', 'status' => 'countered']);
        $first->counters()->create(['product_id' => $first->product_id, 'customer_id' => $first->customer_id, 'offered_price' => 290000, 'message' => 'Paling bisa 290 ribu, Kak.']);
        Offer::create(['product_id' => $products[7]->id, 'customer_id' => $customers[0]->id, 'offered_price' => 100000, 'status' => 'rejected']);

        // Satu barang sudah dipesan dan menunggu pembayaran.
        $reserved = $this->product(['elektronik', 'Monitor LG 22 Inci', 900000, 'good', 'Layar bersih tanpa dead pixel, lengkap dengan kabel HDMI.'], $owners[0], $categories, 'reserved', now()->subDays(4));
        $this->transaction($reserved, $customers[1], 850000, 'unpaid', now()->subHours(5));

        // Riwayat penjualan enam bulan terakhir.
        $history = [
            ['elektronik', 'Printer Canon IP2770'], ['fashion', 'Kemeja Flanel'], ['buku', 'Kamus Oxford'],
            ['furnitur', 'Kursi Kantor'], ['lainnya', 'Tenda Camping'], ['elektronik', 'Speaker Bluetooth JBL'],
        ];

        for ($month = 5; $month >= 0; $month--) {
            for ($n = 0; $n < 2 + (5 - $month) % 3; $n++) {
                $k = $month * 3 + $n;
                [$slug, $name] = $history[$k % count($history)];
                $date = now()->subMonthsNoOverflow($month)->startOfMonth()->addDays($n * 5)->setTime(10 + $n, 0)->min(now()->subDay());
                $price = 100000 + ($k * 37 % 12) * 50000;
                $status = $k % 7 === 6 ? 'refunded' : 'paid';
                $product = $this->product([$slug, $name, $price, 'good', 'Barang bekas terawat, siap pakai.'], $owners[$k % 3], $categories, $status === 'paid' ? 'sold' : 'available', $date->copy()->subDays(3));
                $transaction = $this->transaction($product, $customers[$k % 3], round($price * 0.9, -3), $status, $date);

                if ($status === 'paid') {
                    $transaction->review()->create([
                        'reviewer_id' => $transaction->customer_id,
                        'reviewee_id' => $transaction->owner_id,
                        'rating' => [5, 4, 5, 3, 5][$k % 5],
                        'comment' => ['Barang sesuai deskripsi.', 'Penjual ramah, pengiriman cepat.', 'Mantap, masih seperti baru.', 'Cukup baik, ada lecet sedikit.', 'Recommended!'][$k % 5],
                        'created_at' => $date->copy()->addDay()->min(now()),
                    ]);
                }
            }
        }

        // Rekening penjual dan satu permintaan pencairan yang menunggu admin.
        foreach ($owners as $i => $owner) {
            $owner->bankAccount()->create(['bank_name' => 'Bank Contoh', 'account_number' => '000000000'.$i, 'account_holder' => $owner->name]);
        }
        app(PayoutService::class)->request($owners[0], 100000);

        // Contoh wishlist dan laporan yang perlu diperiksa admin.
        $customers[0]->wishlist()->attach([$products[4]->id, $products[11]->id]);
        $products[5]->reports()->create(['reporter_id' => $customers[1]->id, 'reason' => 'counterfeit', 'description' => 'Logonya terlihat berbeda dari yang asli.']);

        // Contoh percakapan pada barang pertama.
        $products[0]->messages()->createMany([
            ['sender_id' => $customers[0]->id, 'receiver_id' => $products[0]->owner_id, 'body' => 'Halo, laptopnya masih ada?', 'read_at' => now(), 'created_at' => now()->subHours(3)],
            ['sender_id' => $products[0]->owner_id, 'receiver_id' => $customers[0]->id, 'body' => 'Masih ada, Kak. Silakan ajukan tawaran.', 'created_at' => now()->subHours(2)],
        ]);
    }

    private function product(array $data, User $owner, $categories, string $status, $date): Product
    {
        [$slug, $name, $price, $condition, $description] = $data;

        return Product::create([
            'owner_id' => $owner->id,
            'category_id' => $categories[$slug],
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'condition' => $condition,
            'status' => $status,
            'created_at' => $date,
        ]);
    }

    private function transaction(Product $product, User $customer, float $price, string $status, $date): Transaction
    {
        $offer = Offer::create([
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'offered_price' => $price,
            'status' => 'accepted',
            'created_at' => $date,
        ]);

        return Transaction::create([
            'offer_id' => $offer->id,
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'owner_id' => $product->owner_id,
            'final_price' => $price,
            'commission' => PayoutService::commissionFor($price),
            'payment_status' => $status,
            'paid_at' => $status === 'unpaid' ? null : $date,
            'shipping_address' => $status === 'unpaid' ? null : 'Jl. Contoh No. 1, Banjarbaru',
            'courier' => $status === 'paid' ? 'JNE' : null,
            'tracking_number' => $status === 'paid' ? 'DEMO'.$offer->id : null,
            'shipped_at' => $status === 'paid' ? $date : null,
            'received_at' => $status === 'paid' ? $date->copy()->addDay()->min(now()) : null,
            'created_at' => $date,
        ]);
    }
}
