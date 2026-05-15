<?php

namespace App\Http\Controllers\Seller;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Mail\PaymentConfirmedForUser;
use App\Mail\PaymentConfirmedForSeller;
use App\Mail\PaymentConfirmedForAdmin;
use Illuminate\Support\Facades\Mail;

class SellerOrderController extends Controller
{
    public function index()
    {
        $sellerId = Auth::guard('seller')->id();

        $orderIds = OrderItem::whereHas('product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })->pluck('order_id')->unique();

        $orders = Order::whereIn('id', $orderIds)
            ->with(['user', 'orderItems.product'])
            ->latest()
            ->get();

        $seller = Auth::guard('seller')->user()->load('store');

        return view('seller.orders.index', compact('orders', 'seller'));
    }

    // عرض تفاصيل الطلب
    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);
        return view('seller.orders.show', compact('order'));
    }
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $sellerId = Auth::guard('seller')->id();

        if ($order->orderItems->every(fn($item) => $item->product->seller_id !== $sellerId)) {
            abort(403, 'لا يمكنك حذف هذا الطلب');
        }

        $order->delete();
        return back()->with('success', 'تم حذف الطلب بنجاح');
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $item = \App\Models\OrderItem::with('product')->findOrFail($id);

        // التأكد من أن البائع هو صاحب المنتج
        if ($item->product->seller_id !== auth()->id()) {
            abort(403, 'غير مصرح لك.');
        }

        $item->status = $request->status;
        $item->save();

        return back()->with('success', 'تم تحديث حالة العنصر بنجاح.');
    }
    public function updateItemStatus(Request $request, $id)
    {
        $item = OrderItem::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,completed,canceled',
        ]);

        $item->status = $request->status;
        $item->save();

        return back()->with('success', 'تم تحديث حالة المنتج بنجاح.');
    }

    // public function confirmPayment($orderId)
    // {
    //     $order = Order::with('orderItems.product', 'user')->findOrFail($orderId);
    //     $sellerId = auth('seller')->id();
    //     $seller = auth('seller')->user();

    //     $ownsAnyItem = $order->orderItems->contains(fn($item) => $item->product->seller_id === $sellerId);

    //     if (!$ownsAnyItem) {
    //         abort(403, 'لا يمكنك تأكيد الدفع لهذا الطلب');
    //     }

    //     $order->payment_confirmed = true;
    //     $order->status = 'قيد التوصيل'; // تحديث الحالة العامة للطلب
    //     $order->save();

    //     // إشعار المستخدم
    //     if ($order->user && $order->user->email) {
    //         Mail::to($order->user->email)->send(new PaymentConfirmedForUser($order));
    //     }

    //     // إشعار البائع
    //     if ($seller->email) {
    //         Mail::to($seller->email)->send(new PaymentConfirmedForSeller($order));
    //     }

    //     // إشعار الإدارة
    //     Mail::to('admin@example.com')->send(new PaymentConfirmedForAdmin($order));

    //     return back()->with('success', 'تم تأكيد الدفع وتحديث حالة الطلب وإرسال الإشعارات');
    // }
}
