<?php

namespace App\Http\Controllers\Seller;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;

class SellerDashboardController extends Controller
{
    public function index()
    {

        $seller = Auth::guard('seller')->user()->load('store');
        $store = $seller->store;
        if ($store && !$store->is_active) {
            session()->flash('warning', 'تم إيقاف متجرك بسبب تكرار فشل الدفع، يرجى تعبئة الرصيد لإعادة التفعيل.');
        }
        // جلب معلومات البائع
        $productIds = Product::where('seller_id', $seller->id)->pluck('id');

        // جلب معرفات المنتجات الخاصة بالبائع

        $productsCount = $productIds->count();

        // جلب الطلبات المرتبطة بمنتجات البائع
        $orderItemIds = OrderItem::whereIn('product_id', $productIds)->pluck('order_id')->unique();
        $ordersCount = $orderItemIds->count();

        // حساب إجمالي المبيعات
        $totalSales = OrderItem::whereIn('product_id', $productIds)
            ->selectRaw('SUM(price * quantity) as total')
            ->value('total') ?? 0;

        // حساب متوسط التقييمات
        $averageRating = Review::whereIn('product_id', $productIds)->avg('rating');
        $averageRating = $averageRating ? round($averageRating, 1) : 0;

        // آخر 5 طلبات
        $latestOrders = Order::whereIn('id', $orderItemIds)
            ->latest()
            ->take(5)
            ->get();
        // جلب تفاصيل الطلبات
        foreach ($latestOrders as $order) {
            $order->items = OrderItem::where('order_id', $order->id)
                ->with('product')
                ->get();
        }
        // جلب تفاصيل المنتجات
        foreach ($latestOrders as $order) {
            foreach ($order->items as $item) {
                $item->product = Product::find($item->product_id);
            }
        }

        // أكثر منتج مبيعًا
        $topProduct = OrderItem::whereIn('product_id', $productIds)
            ->selectRaw('product_id, COUNT(*) as count')
            ->groupBy('product_id')
            ->orderByDesc('count')
            ->first();

        $topProductInfo = $topProduct ? Product::find($topProduct->product_id) : null;

        return view('seller.dashboard', compact(
            'productsCount',
            'ordersCount',
            'totalSales',
            'averageRating',
            'latestOrders',
            'topProductInfo',
            'seller',



        ));
    }
    public function activateStore()
    {
        $seller = Auth::guard('seller')->user();
        $store = $seller->store;

        if (!$store) {
            return back()->with('error', 'لم يتم العثور على المتجر.');
        }

        $subscriptionPrice = 100;

        if ($store->wallet_balance >= $subscriptionPrice) {
            $store->wallet_balance -= $subscriptionPrice;
            $store->is_active = true;
            $store->save();

            \App\Models\PaymentShop::create([
                'store_id' => $store->id,
                'amount' => $subscriptionPrice,
                'payment_type' => 'manual_reactivation',
                'status' => 'paid',
            ]);

            return redirect()->route('seller.dashboard')->with('success', 'تم تفعيل المتجر بنجاح.');
        } else {
            return back()->with('error', 'الرصيد غير كافٍ لتفعيل المتجر.');
        }
    }
    public function subscriptionHistory()
    {
        $seller = auth()->user()->seller;
        $store = $seller->store;

        $subscriptions = $store->paymentShops()->latest()->get();

        return view('seller.subscriptions.index', compact('subscriptions'));
    }
    public function subscriptions()
    {
        $seller = auth()->guard('seller')->user();

        if (!$seller || !$seller->store) {
            return redirect()->back()->with('error', 'لا يوجد متجر مرتبط بهذا الحساب.');
        }

        $store = $seller->store;
        $payments = \App\Models\PaymentShop::where('store_id', $store->id)->latest()->paginate(10);

        return view('seller.subscriptions.index', compact('payments'));
    }
}
