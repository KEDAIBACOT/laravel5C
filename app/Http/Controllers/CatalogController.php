<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Halaman publik: bisa dibuka tanpa login. */
class CatalogController extends Controller
{
    private const SORTS = ['newest' => 'Terbaru', 'cheapest' => 'Termurah', 'priciest' => 'Termahal'];

    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string'],
            'condition' => ['nullable', Rule::in(Product::CONDITIONS)],
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
        ]);

        $products = Product::listed()
            ->with('category', 'owner', 'primaryImage')
            ->when($filter['q'] ?? null, fn ($query, $q) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")))
            ->when($filter['category'] ?? null, fn ($query, $slug) => $query->whereRelation('category', 'slug', $slug))
            ->when($filter['condition'] ?? null, fn ($query, $condition) => $query->where('condition', $condition))
            ->when($filter['min'] ?? null, fn ($query, $min) => $query->where('price', '>=', $min))
            ->when($filter['max'] ?? null, fn ($query, $max) => $query->where('price', '<=', $max));

        match ($filter['sort'] ?? 'newest') {
            'cheapest' => $products->orderBy('price'),
            'priciest' => $products->orderByDesc('price'),
            default => $products->latest(),
        };

        return view('catalog.index', [
            'products' => $products->orderByDesc('id')->paginate(12)->withQueryString(),
            'categories' => Category::withCount(['products' => fn ($query) => $query->listed()])->orderBy('name')->get(),
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Request $request, Product $product)
    {
        $user = $request->user();
        abort_if($product->isHidden() && ! $user?->can('manage', $product), 404);

        return view('catalog.show', [
            'product' => $product->load('category', 'owner', 'images', 'primaryImage'),
            'rating' => $product->owner->receivedReviews()->avg('rating'),
            'reviewCount' => $product->owner->receivedReviews()->count(),
            'isSaved' => $user?->wishlist()->whereKey($product->id)->exists() ?? false,
            'similar' => Product::listed()->with('category', 'owner', 'primaryImage')
                ->where('category_id', $product->category_id)->whereKeyNot($product->id)->latest()->take(4)->get(),
        ]);
    }

    public function seller(User $user)
    {
        abort_unless($user->isOwner(), 404);

        return view('catalog.seller', [
            'seller' => $user,
            'products' => $user->products()->listed()->with('category', 'owner', 'primaryImage')->latest()->paginate(12),
            'soldCount' => $user->sales()->where('payment_status', 'paid')->count(),
            'rating' => $user->receivedReviews()->avg('rating'),
            'reviews' => $user->receivedReviews()->with('reviewer', 'transaction.product')->latest()->take(10)->get(),
        ]);
    }
}
