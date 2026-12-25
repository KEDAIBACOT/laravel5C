@extends('layouts.app')
@section('title', 'Chat dengan '.$other->name)
@section('content')
    <div class="card" style="max-width: 48rem">
        <div class="card-header d-flex align-items-center gap-2">
            <x-product-photo :product="$product" size="thumb" />
            <div><a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a><br>{{ Format::rupiah($product->price) }}</div>
        </div>
        <div id="chat" class="card-body chat" role="log" aria-label="Isi percakapan" tabindex="0">@include('messages.bubbles')</div>
        <form method="post" action="{{ route('messages.store', [$product, $other]) }}" class="card-footer d-flex gap-2">
            @csrf
            <input name="body" class="form-control" maxlength="1000" placeholder="Tulis pesan" aria-label="Tulis pesan" autocomplete="off" required autofocus>
            <button class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
@push('scripts')
    <script>
        (() => {
            const chat = document.getElementById('chat');
            const url = @json(route('messages.show', [$product, $other]));
            chat.scrollTop = chat.scrollHeight;
            setInterval(async () => {
                if (document.hidden) return;
                const last = chat.querySelector('.bubble:last-child')?.dataset.id ?? 0;
                const response = await fetch(`${url}?partial=1&after=${last}`).catch(() => null);
                if (!response?.ok || response.redirected) return;
                const html = (await response.text()).trim();
                if (!html) return;
                chat.insertAdjacentHTML('beforeend', html);
                chat.scrollTop = chat.scrollHeight;
            }, 5000);
        })();
    </script>
@endpush
