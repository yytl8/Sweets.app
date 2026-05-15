<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\wishlist;
use App\Models\Product;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function toggle($productId)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'يرجى تسجيل الدخول أولاً.');
        }

        $exists = $user->wishlist()->where('product_id', $productId)->exists();

        if ($exists) {
            $user->wishlist()->detach($productId);
            return back()->with('success', 'تمت الإزالة من المفضلة.');
        } else {
            $user->wishlist()->attach($productId);
            return back()->with('success', 'تمت الإضافة إلى المفضلة.');
        }
    }
    public function count()
    {
        $count = wishlist::where('user_id', auth()->id())->sum('quantity');
        return response()->json(['count' => $count]);
    }
    public static function getwishlistCount()
    {
        if (auth()->check()) {
            return wishlist::where('user_id', auth()->id())->sum('quantity');
        } else {
            $wishlist = session()->get('wishlist', []);
            return collect($wishlist)->sum('quantity');
        }
    }
    public function destroy(Product $product)
    {
        auth()->user()->wishlists()->detach($product->id);

        return back()->with('success', 'تمت إزالة المنتج من المفضلة.');
    }
}
