<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('wishlist', [
            'products' => $request->user()->wishlist()->whereNull('hidden_at')
                ->with('category', 'owner', 'primaryImage')->orderByDesc('wishlists.id')->paginate(12),
        ]);
    }

    /** Simpan barang, atau lepas jika sudah tersimpan. */
    public function toggle(Request $request, Product $product)
    {
        $result = $request->user()->wishlist()->toggle($product);

        return back()->with('success', $result['attached'] ? 'Barang disimpan ke wishlist.' : 'Barang dihapus dari wishlist.');
    }
}
