<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $product = DB::table('products')->where('id', $productId)->first();
        if (!$product) {
            abort(404);
        }

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $userId = $request->user()->id;

        $existing = Review::where('product_id', $productId)->where('user_id', $userId)->first();
        if ($existing) {
            return back()->withErrors(['rating' => 'You have already reviewed this product.']);
        }

        Review::create([
            'product_id' => $productId,
            'user_id'    => $userId,
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('status', 'review-submitted');
    }
}
