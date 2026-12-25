<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use App\Services\OfferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OfferController extends Controller
{
    public function __construct(private OfferService $offers) {}

    public function index(Request $request)
    {
        $offers = Offer::visibleTo($request->user())->with('product', 'customer', 'parent')
            ->when($request->string('q')->trim()->value(), fn ($query, $q) => $query->where(fn ($w) => $w
                ->whereRelation('product', 'name', 'like', "%{$q}%")
                ->orWhereRelation('customer', 'name', 'like', "%{$q}%")))
            ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('offers.index', compact('offers'));
    }

    public function show(Offer $offer)
    {
        Gate::authorize('view', $offer);

        return view('offers.show', [
            'offer' => $offer->load('product.owner', 'product.primaryImage', 'customer'),
            'thread' => $offer->thread(),
        ]);
    }

    public function store(Request $request, Product $product)
    {
        Gate::authorize('offer', $product);
        $data = $request->validate($this->rules());

        $offer = $this->offers->submit($product, $request->user(), $data['offered_price'], $data['message'] ?? null);

        return redirect()->route('offers.show', $offer)->with('success', 'Tawaran berhasil dikirim.');
    }

    public function counter(Request $request, Offer $offer)
    {
        Gate::authorize('respond', $offer);
        $data = $request->validate($this->rules());
        $counter = $this->offers->counter($offer, $data['offered_price'], $data['message'] ?? null);

        return redirect()->route('offers.show', $counter)->with('success', 'Penawaran balik berhasil dikirim.');
    }

    public function accept(Offer $offer)
    {
        Gate::authorize('respond', $offer);
        $transaction = $this->offers->accept($offer);

        return redirect()->route('transactions.show', $transaction)->with('success', 'Tawaran disetujui. Transaksi sudah dibuat.');
    }

    public function reject(Offer $offer)
    {
        Gate::authorize('respond', $offer);
        $this->offers->reject($offer);

        return back()->with('success', 'Tawaran ditolak.');
    }

    public function cancel(Offer $offer)
    {
        Gate::authorize('cancel', $offer);
        $this->offers->cancel($offer);

        return back()->with('success', 'Tawaran dibatalkan.');
    }

    private function rules(): array
    {
        return [
            'offered_price' => ['required', 'integer', 'min:1000'],
            'message' => ['nullable', 'string', 'max:500'],
        ];
    }
}
