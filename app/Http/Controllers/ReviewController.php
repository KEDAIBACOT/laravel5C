<?php

namespace App\Http\Controllers;

use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        return view('reviews.index', [
            'reviews' => Review::with('transaction.product', 'reviewer', 'reviewee')->latest('id')->paginate(10),
        ]);
    }
}
