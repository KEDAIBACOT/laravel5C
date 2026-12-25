@extends('layouts.shop')
@section('title', $product->name)
@section('content')
    <nav aria-label="Jejak halaman"><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}">Katalog</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
    </ol></nav>
    <div class="row g-4">
        <div class="col-md-6">@include('products.gallery')</div>
        <div class="col-md-6">
            <h1 class="fs-3">{{ $product->name }}</h1>
            <div class="fs-3 fw-semibold">{{ Format::rupiah($product->price) }}</div>
            <p><x-status :value="$product->status" /> Kondisi {{ strtolower(Format::label($product->condition)) }} · Ditambahkan {{ Format::date($product->created_at) }}</p>
            <p style="white-space: pre-line">{{ $product->description }}</p>
            <p>
                Dijual oleh <a href="{{ route('catalog.seller', $product->owner) }}">{{ $product->owner->name }}</a><br>
                @if ($reviewCount)<x-stars :rating="$rating" /> {{ number_format($rating, 1, ',') }} dari {{ $reviewCount }} ulasan @else<span class="text-body-secondary">Belum ada ulasan</span>@endif
            </p>
            {{-- tindakan --}}
            @if (auth()->user()?->isCustomer())
                <p><a href="{{ route('messages.show', [$product, $product->owner]) }}" class="btn btn-outline-secondary"><i class="bi bi-chat-dots" aria-hidden="true"></i> Tanya penjual</a>
                    <button form="wishlist" class="btn btn-outline-secondary"><i class="bi bi-heart{{ $isSaved ? '-fill' : '' }}" aria-hidden="true"></i> {{ $isSaved ? 'Hapus dari wishlist' : 'Simpan ke wishlist' }}</button>
                </p>
                <form id="wishlist" method="post" action="{{ route('wishlist.toggle', $product) }}">@csrf</form>
            @endif
            <div id="tawar">
                @guest
                    @if ($product->isAvailable())<a href="{{ route('catalog.offer', $product) }}" class="btn btn-primary">Masuk untuk menawar</a>@endif
                @endguest
                @can('offer', $product)
                    <form method="post" action="{{ route('offers.store', $product) }}" class="card">
                        @csrf
                        <div class="card-header"><h2 class="card-title fs-6 fw-semibold">Ajukan tawaran</h2></div>
                        <div class="card-body d-grid gap-3">
                            <div><x-input name="offered_price" label="Harga tawaran (Rp)" type="number" min="1000" :max="(int) $product->price" step="1" required :help="'Maksimal '.Format::rupiah($product->price)" /></div>
                            <div><x-input name="message" label="Pesan (opsional)" maxlength="500" /></div>
                            <button class="btn btn-primary">Kirim tawaran</button>
                        </div>
                    </form>
                @endcan
                @can('manage', $product)<a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary">Kelola barang</a>@endcan
            </div>
        </div>
    </div>
    @can('report', $product)
        <details class="mt-4" style="max-width: 32rem">
            <summary class="text-body-secondary">Laporkan barang ini</summary>
            <form method="post" action="{{ route('product-reports.store', $product) }}" class="d-grid gap-3 mt-3">
                @csrf
                <div>
                    <label for="reason" class="form-label">Alasan</label>
                    <select id="reason" name="reason" class="form-select">
                        @foreach (\App\Models\ProductReport::REASONS as $reason)<option value="{{ $reason }}" @selected(old('reason') === $reason)>{{ Format::label($reason) }}</option>@endforeach
                    </select>
                </div>
                <div><x-input name="description" label="Keterangan" maxlength="500" help="Wajib diisi jika memilih Lainnya." /></div>
                <div><button class="btn btn-outline-danger">Kirim laporan</button></div>
            </form>
        </details>
    @endcan
    @if ($similar->isNotEmpty())
        <h2 class="fs-5 mt-5 mb-3">Barang serupa</h2>
        <div class="catalog">@foreach ($similar as $item)<x-product-card :product="$item" />@endforeach</div>
    @endif
@endsection
