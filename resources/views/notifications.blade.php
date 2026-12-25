@extends('layouts.app')
@section('title', 'Notifikasi')
@section('actions')
    @if (auth()->user()->unreadNotifications()->exists())
        <form method="post" action="{{ route('notifications.read-all') }}">@csrf @method('patch')<button class="btn btn-outline-secondary">Tandai semua sudah dibaca</button></form>
    @endif
@endsection
@section('content')
    <div class="card" style="max-width: 48rem">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $notification)
                <a href="{{ route('notifications.open', $notification->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between gap-3">
                    <span @class(['fw-semibold' => $notification->unread()])>{{ $notification->data['message'] }}@if ($notification->unread())<span class="visually-hidden"> (belum dibaca)</span>@endif</span>
                    <span class="small text-body-secondary text-nowrap">{{ $notification->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="text-body-secondary text-center py-4 mb-0">Belum ada notifikasi.</p>
            @endforelse
        </div>
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection
