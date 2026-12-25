@extends('layouts.app')
@section('title', 'Ulasan')
@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Nilai</th><th>Komentar</th><th>Barang</th><th>Dari</th><th>Untuk</th><th>Tanggal</th>@if (auth()->user()->isAdmin())<th></th>@endif</tr></thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td><x-stars :rating="$review->rating" /></td>
                            <td>{{ $review->comment }}</td>
                            <td><a href="{{ route('transactions.show', $review->transaction) }}">{{ $review->transaction->product->name }}</a></td>
                            <td>{{ $review->reviewer->name }}</td>
                            <td>{{ $review->reviewee->name }}</td>
                            <td class="text-nowrap">{{ Format::date($review->created_at) }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end"><x-confirm :id="'hapus-'.$review->id" :action="route('reviews.destroy', $review)" method="delete" label="Hapus" title="Hapus ulasan ini?" button="btn-sm btn-outline-danger">Hapus hanya ulasan yang melanggar ketentuan. Pembeli dapat menulis ulasan baru.</x-confirm></td>
                            @endif
                        </tr>
                    @empty
                        <x-empty colspan="7">Belum ada ulasan.</x-empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $reviews->links() }}</div>
@endsection
