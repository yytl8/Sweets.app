<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // public function store(Request $request, $productId)
    // {
    //     $request->validate([
    //         'rating' => 'required|integer|between:1,5',
    //         'comment' => 'required|string',
    //         'product_id' => 'required|exists:products,id',  // تأكد من أن المنتج موجود
    //     ]);

    //     // إنشاء التقييم
    //     $review = new Review();
    //     $review->user_id = auth()->id();
    //     $review->product_id = $productId;
    //     $review->rating = $request->rating;
    //     $review->comment = $request->comment;
    //     $review->save();

    //     return redirect()->route('products.show', $productId)->with('success', 'تم إضافة التقييم بنجاح!');
    // }
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
            'product_id' => 'required|exists:products,id',
        ]);

        // التحقق مما إذا كان المستخدم قد كتب تقييمًا لهذا المنتج من قبل
        $existingReview = Review::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($existingReview) {
            return redirect()->route('products.show', $productId)
                ->with('error', 'لقد قمت بتقييم هذا المنتج مسبقاً.');
        }

        // إنشاء التقييم الجديد
        $review = new Review();
        $review->user_id = auth()->id();
        $review->product_id = $productId;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        return redirect()->route('products.show', $productId)
            ->with('success', 'تم إضافة التقييم بنجاح!');
    }
    public function destroy(Review $review)
    {
        if ($review->user_id !== auth()->id()) {
            return response()->json(['error' => 'ليس لديك صلاحية لحذف هذا التقييم.'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'تم حذف التقييم.']);
    }
    public function form(Product $product)
    {
        $alreadyReviewed = $product->reviews()->where('user_id', auth()->id())->exists();

        if (!$alreadyReviewed) {
            return view('frontend.products.review_form', compact('product'))->render();
        }

        return '<div class="alert alert-info mt-4 text-center text-dark">لقد قمت بتقييم هذا المنتج مسبقاً. يمكنك حذف التقييم لإضافة تقييم جديد.</div>';
    }
}
