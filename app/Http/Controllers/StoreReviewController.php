<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StoreReview;
use Illuminate\Http\Request;

class StoreReviewController extends Controller
{
    public function store(Request $request, $storeId)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ]);

        \App\Models\StoreReview::create([
            'store_id' => $storeId,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'تم إرسال تقييمك بنجاح.');
    }
}
