@if ($product->images->count() > 1)
    <div id="galeri" class="carousel slide card overflow-hidden">
        <div class="carousel-inner">
            @foreach ($product->images->sortByDesc('is_primary') as $image)
                <div @class(['carousel-item', 'active' => $loop->first])><img src="{{ asset('storage/'.$image->path) }}" class="photo" alt="Foto {{ $loop->iteration }} {{ $product->name }}"></div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#galeri" data-bs-slide="prev" aria-label="Foto sebelumnya"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#galeri" data-bs-slide="next" aria-label="Foto berikutnya"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
    </div>
@else
    <div class="card overflow-hidden"><x-product-photo :product="$product" /></div>
@endif
