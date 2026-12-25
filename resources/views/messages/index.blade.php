@extends('layouts.app')
@section('title', 'Pesan')
@section('content')
    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($conversations as $chat)
                <a href="{{ route('messages.show', [$chat->product, $chat->other]) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                    <x-product-photo :product="$chat->product" size="thumb" />
                    <span class="flex-grow-1" style="min-width: 0">
                        <span class="d-block"><strong>{{ $chat->other->name }}</strong> · {{ $chat->product->name }}</span>
                        <span class="d-block text-truncate text-body-secondary">{{ $chat->last->sender_id === auth()->id() ? 'Anda: ' : '' }}{{ $chat->last->body }}</span>
                    </span>
                    <span class="text-end small text-body-secondary text-nowrap">{{ $chat->last->created_at->diffForHumans(short: true) }}@if ($chat->unread)<br><span class="badge text-bg-warning">{{ $chat->unread }} baru</span>@endif</span>
                </a>
            @empty
                <p class="text-body-secondary text-center py-4 mb-0">{{ auth()->user()->isCustomer() ? 'Belum ada pesan. Buka halaman barang, lalu tekan "Tanya penjual".' : 'Belum ada pesan dari pembeli.' }}</p>
            @endforelse
        </div>
    </div>
@endsection
