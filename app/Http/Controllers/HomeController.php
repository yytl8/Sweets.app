<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use App\Models\User;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
$usersCount = User::count();
        // المنتجات الأكثر مبيعاً من متاجر مفعّلة
        $topSellingProducts = Product::with('store')
            ->whereHas('store', function ($q) {
                $q->where('is_active', true);
            })
            ->withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->take(4)
            ->get();

        // المنتجات الأعلى تقييماً من متاجر مفعّلة
        $topRatedProducts = Product::with('store')
            ->whereHas('store', function ($q) {
                $q->where('is_active', true);
            })
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get();

        // أفضل المنتجات من متاجر مفعّلة
        $products = Product::with('store')
            ->whereHas('store', function ($q) {
                $q->where('is_active', true);
            })
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->limit(10)
            ->get();

        // المتاجر الأعلى تقييماً والمفعّلة فقط
        $topRatedStores = Store::with('seller')
            ->where('is_active', true)
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get();

        // المتاجر المختارة عشوائياً والمفعّلة فقط
        $featuredStores = Store::with('seller')
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(6)
            ->get();

        $productsCount = Product::count();
        $storesCount = Store::count();
        $clientsCount = User::where('role', 'client')->count();

        $offers = Product::with('store')
            ->whereHas('store', function ($q) {
                $q->where('is_active', true);
            })
            ->where('discount', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact(
            'categories',
            'products',
            'offers',
            'featuredStores',
            'topSellingProducts',
            'topRatedProducts',
            'topRatedStores',
            'productsCount',
            'storesCount',
            'usersCount',
        ));
    }
}
