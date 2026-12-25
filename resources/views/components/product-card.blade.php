@props(['product'])
<article class="card item">
    <x-product-photo :product="$product" />
    <div class="card-body p-2">
        <h3 class="fs-6 fw-normal mb-1"><a href="{{ route('catalog.show', $product) }}" class="name stretched-link text-body text-decoration-none">{{ $product->name }}</a></h3>
        <div class="price">{{ Format::rupiah($product->price) }}</div>
        <div class="small text-body-secondary">{{ Format::label($product->condition) }} · {{ $product->owner->name }}</div>
    </div>
    {{ $slot }}
</article>
