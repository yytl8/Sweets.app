<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Review;


class DashboardController extends Controller
{
    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $productIds = Product::where('seller_id', $seller->id)->pluck('id');

        $productsCount = $productIds->count();
        $ordersCount = OrderItem::whereIn('product_id', $productIds)->count();
        $totalSales = OrderItem::whereIn('product_id', $productIds)->sum(DB::raw('price * quantity'));
        $averageRating = Review::whereIn('product_id', $productIds)->avg('rating');
        $averageRating = $averageRating ? round($averageRating, 1) : 0;

        $latestOrderItems = OrderItem::whereIn('product_id', $productIds)
            ->with(['product', 'order'])
            ->latest()
            ->take(5)
            ->get();

        $topProductInfo = OrderItem::selectRaw('product_id, COUNT(*) as count')
            ->whereIn('product_id', $productIds)
            ->groupBy('product_id')
            ->orderByDesc('count')
            ->first();

        return view('seller.dashboard', compact(
            'productsCount',
            'ordersCount',
            'totalSales',
            'averageRating',
            'latestOrderItems',
            'topProductInfo'
        ));
    }
}
