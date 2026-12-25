<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        return view('reviews.index', [
            'reviews' => Review::visibleTo($request->user())->with('transaction.product', 'reviewer', 'reviewee')->latest('id')->paginate(10),
        ]);
    }

    public function store(Request $request, Transaction $transaction)
    {
        Gate::authorize('review', $transaction);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $transaction->review()->create($data + [
            'reviewer_id' => $transaction->customer_id,
            'reviewee_id' => $transaction->owner_id,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda.');
    }

    /** Hapus ulasan yang melanggar, khusus admin. */
    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
