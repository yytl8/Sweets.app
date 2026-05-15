<?php
// app/Http/Controllers/StoreController.php
namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\Seller;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::where('is_active', true)->latest()->paginate(12);
        return view('frontend.store.index', compact('stores'));
    }

    public function show($seller_id)
    {
        $store = Store::with('products')
            ->where('seller_id', $seller_id)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.store.show', compact('store'));
    }

    public function publicView($userstore)
    {
        $seller = \App\Models\Seller::where('userstore', $userstore)->firstOrFail();
        $store = $seller->store;
        $products = $seller->products()->latest()->get();
        $reviews = $store->reviews()->latest()->take(5)->get();

        $avgRating = round($store->reviews()->avg('rating'), 1);

        return view('frontend.store.public', compact('seller', 'store', 'products', 'reviews', 'avgRating'));
    }
}
