<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Seller;
use App\Models\Wallet;

class AdminDashboardController extends Controller
{

    public function index()
    {
        $sellersCount = Seller::count();
        $productsCount = Product::count();
        $categoriesCount = Category::count();
        $usersCount = User::count();
        $ordersCount = Order::count();

        // حساب رصيد المحفظة، افترض أنه مجموع أرصدة كل البائعين مثلاً
        $adminId = auth()->user()->id; // إذا كان الادمن مسجل دخول
        $walletBalance = Wallet::where('admin_id', $adminId)->sum('balance');

        // بيانات الطلبات الشهرية (مثال)
        $monthlyOrders = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month');

        return view('admin.dashboard', compact(
            'sellersCount',
            'productsCount',
            'categoriesCount',
            'usersCount',
            'ordersCount',
            'walletBalance',
            'monthlyOrders'
        ));
    }
}
