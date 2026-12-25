<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::visibleTo($request->user())->with('category', 'owner', 'primaryImage')
            ->when($request->string('q')->trim()->value(), fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->when($request->input('category'), fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        Gate::authorize('create', Product::class);

        return view('products.form', $this->formData(new Product));
    }

    public function store(ProductRequest $request)
    {
        $product = DB::transaction(function () use ($request) {
            $product = Product::create($request->productData());
            $this->syncImages($product, $request);

            return $product;
        });

        return redirect()->route('products.show', $product)->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Request $request, Product $product)
    {
        $user = $request->user();

        return view('products.show', [
            'product' => $product->load('category', 'owner', 'images', 'primaryImage'),
            'offers' => $product->offers()->visibleTo($user)->with('customer', 'product', 'parent')->latest('id')->get(),
        ]);
    }

    public function edit(Product $product)
    {
        Gate::authorize('manage', $product);

        if (! $product->isAvailable()) {
            return $this->locked($product);
        }

        return view('products.form', $this->formData($product->load('images')));
    }

    public function update(ProductRequest $request, Product $product, Notifier $notifier)
    {
        if (! $product->isAvailable()) {
            return $this->locked($product);
        }

        DB::transaction(function () use ($request, $product, $notifier) {
            $oldPrice = (float) $product->price;
            $product->update($request->productData());
            $this->syncImages($product, $request);

            if ((float) $product->price < $oldPrice && ! $product->isHidden()) {
                $notifier->priceDropped($product, $oldPrice);
            }
        });

        return redirect()->route('products.show', $product)->with('success', 'Barang berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('manage', $product);

        if ($product->transactions()->exists()) {
            return back()->withErrors(['product' => 'Barang yang sudah punya transaksi tidak dapat dihapus.']);
        }

        $paths = $product->images()->pluck('path')->all();
        $product->delete();
        Storage::disk('public')->delete($paths);

        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'owners' => User::where('role', 'owner')->orderBy('name')->get(),
        ];
    }

    private function locked(Product $product)
    {
        return redirect()->route('products.show', $product)
            ->withErrors(['product' => 'Barang yang sudah dipesan atau terjual tidak dapat diubah.']);
    }

    /** Hapus foto yang dicentang, simpan foto baru, lalu pastikan ada tepat satu foto utama. */
    private function syncImages(Product $product, ProductRequest $request): void
    {
        $removed = $product->images()->whereIn('id', $request->input('remove_images', []))->get();
        $removed->each->delete();
        Storage::disk('public')->delete($removed->pluck('path')->all());

        foreach ($request->file('images', []) as $file) {
            $product->images()->create(['path' => $file->store('products', 'public')]);
        }

        $images = $product->images()->orderBy('id')->get();
        $primary = $images->firstWhere('id', (int) $request->input('primary_image'))
            ?? $images->firstWhere('is_primary', true)
            ?? $images->first();
        $images->each(fn ($image) => $image->update(['is_primary' => $image->is($primary)]));
    }
}
