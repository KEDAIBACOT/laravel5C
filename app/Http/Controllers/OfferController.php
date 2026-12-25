<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $offers = Offer::with('product', 'customer', 'parent')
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
        return view('offers.show', [
            'offer' => $offer->load('product.owner', 'product.primaryImage', 'customer'),
            'thread' => $offer->thread(),
        ]);
    }
}
