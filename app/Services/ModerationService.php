<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductReport;
use App\Models\User;
use App\Support\Format;
use Illuminate\Support\Facades\DB;

class ModerationService
{
    /** Laporan benar: sembunyikan barang, batalkan tawarannya, dan tutup semua laporan terbuka. */
    public function uphold(ProductReport $report, User $admin): void
    {
        DB::transaction(function () use ($report, $admin) {
            $product = Product::lockForUpdate()->findOrFail($report->product_id);
            $product->update(['hidden_at' => now(), 'hidden_reason' => Format::label($report->reason)]);
            $product->offers()->where('status', 'pending')->update(['status' => 'cancelled']);
            $this->close(ProductReport::where('product_id', $product->id), 'upheld', $admin);
        });
    }

    public function dismiss(ProductReport $report, User $admin): void
    {
        $this->close(ProductReport::whereKey($report->id), 'dismissed', $admin);
    }

    public function restore(Product $product): void
    {
        $product->update(['hidden_at' => null, 'hidden_reason' => null]);
    }

    private function close($reports, string $status, User $admin): void
    {
        $reports->where('status', 'open')->update(['status' => $status, 'handled_by' => $admin->id, 'handled_at' => now()]);
    }
}
