<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReport;
use App\Services\ModerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProductReportController extends Controller
{
    public function __construct(private ModerationService $moderation) {}

    public function store(Request $request, Product $product)
    {
        Gate::authorize('report', $product);
        $data = $request->validate([
            'reason' => ['required', Rule::in(ProductReport::REASONS)],
            'description' => ['nullable', 'required_if:reason,other', 'string', 'max:500'],
        ]);

        // Satu laporan terbuka per orang untuk barang yang sama.
        ProductReport::firstOrCreate(
            ['product_id' => $product->id, 'reporter_id' => $request->user()->id, 'status' => 'open'],
            $data,
        );

        return back()->with('success', 'Laporan diterima. Admin akan memeriksanya.');
    }

    public function index(Request $request)
    {
        return view('product-reports.index', [
            'reports' => ProductReport::with('product.owner', 'reporter', 'handler')
                ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
                ->orderByRaw("case when status = 'open' then 0 else 1 end")->latest('id')
                ->paginate(10)->withQueryString(),
        ]);
    }

    public function uphold(Request $request, ProductReport $report)
    {
        $this->moderation->uphold($report, $request->user());

        return back()->with('success', 'Barang disembunyikan dari katalog.');
    }

    public function dismiss(Request $request, ProductReport $report)
    {
        $this->moderation->dismiss($report, $request->user());

        return back()->with('success', 'Laporan ditutup tanpa tindakan.');
    }

    public function restore(Product $product)
    {
        $this->moderation->restore($product);

        return back()->with('success', 'Barang ditampilkan kembali.');
    }
}
