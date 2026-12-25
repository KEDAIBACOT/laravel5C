@extends('layouts.app')
@section('title', $product->exists ? 'Ubah barang' : 'Tambah barang')
@section('content')
    <form method="post" enctype="multipart/form-data" class="card" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @if ($product->exists) @method('put') @endif
        <div class="card-body row g-3">
            <div class="col-md-8"><x-input name="name" label="Nama barang" :value="$product->name" maxlength="120" required /></div>
            <div class="col-md-4">
                <label for="category_id" class="form-label">Kategori</label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4"><x-input name="price" label="Harga (Rp)" type="number" min="1000" step="1" :value="$product->price ? (int) $product->price : null" required /></div>
            @if (auth()->user()->isAdmin())
            <div class="col-md-4">
                <label for="owner_id" class="form-label">Penjual</label>
                <select id="owner_id" name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                    <option value="">Pilih penjual</option>
                    @foreach ($owners as $owner)
                        <option value="{{ $owner->id }}" @selected(old('owner_id', $product->owner_id) == $owner->id)>{{ $owner->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <fieldset class="col-md-4">
                <legend class="form-label fs-6">Kondisi</legend>
                @foreach (\App\Models\Product::CONDITIONS as $condition)
                    <div class="form-check form-check-inline">
                        <input type="radio" class="form-check-input" id="kondisi-{{ $condition }}" name="condition" value="{{ $condition }}" @checked(old('condition', $product->condition ?? 'good') === $condition)>
                        <label class="form-check-label" for="kondisi-{{ $condition }}">{{ Format::label($condition) }}</label>
                    </div>
                @endforeach
            </fieldset>
            <div class="col-12">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="5" maxlength="3000" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                <div class="form-text">Tulis kekurangan barang dengan jujur supaya pembeli tidak kecewa.</div>
            </div>
            @if ($product->exists && $product->images->isNotEmpty())
                <div class="col-12 d-flex flex-wrap gap-3">
                    @foreach ($product->images as $image)
                        <div style="width: 9rem">
                            <img src="{{ asset('storage/'.$image->path) }}" alt="Foto {{ $loop->iteration }}" class="photo rounded">
                            <div class="form-check"><input type="radio" class="form-check-input" id="utama-{{ $image->id }}" name="primary_image" value="{{ $image->id }}" @checked($image->is_primary)><label class="form-check-label" for="utama-{{ $image->id }}">Foto utama</label></div>
                            <div class="form-check"><input type="checkbox" class="form-check-input" id="buang-{{ $image->id }}" name="remove_images[]" value="{{ $image->id }}"><label class="form-check-label" for="buang-{{ $image->id }}">Hapus</label></div>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="col-12">
                <label for="images" class="form-label">Tambah foto</label>
                <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="form-control @error('images') is-invalid @enderror">
                <div class="form-text">JPG, PNG, atau WebP. Maksimal 5 foto, masing-masing 2 MB.</div>
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ $product->exists ? route('products.show', $product) : route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
