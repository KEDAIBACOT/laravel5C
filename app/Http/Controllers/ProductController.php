<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category', 'owner', 'primaryImage')
            ->when($request->string('q')->trim()->value(), fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->when($request->input('category'), fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function show(Product $product)
    {
        return view('products.show', [
            'product' => $product->load('category', 'owner', 'images', 'primaryImage'),
            'offers' => $product->offers()->with('customer', 'product', 'parent')->latest('id')->get(),
        ]);
    }
}
