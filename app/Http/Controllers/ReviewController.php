<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        return view('reviews.index', [
            'reviews' => Review::visibleTo($request->user())->with('transaction.product', 'reviewer', 'reviewee')->latest('id')->paginate(10),
        ]);
    }
}
