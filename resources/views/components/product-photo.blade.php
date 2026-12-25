@props(['product', 'size' => 'photo'])
@if ($product->primaryImage)
    <img src="{{ asset('storage/'.$product->primaryImage->path) }}" alt="Foto {{ $product->name }}" {{ $attributes->class($size) }} loading="lazy">
@else
    <span {{ $attributes->class([$size, 'no-photo']) }} role="img" aria-label="Belum ada foto"><i class="bi bi-image" aria-hidden="true"></i></span>
@endif
