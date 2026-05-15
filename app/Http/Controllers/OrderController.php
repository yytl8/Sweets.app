<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderItem;
use App\Models\Cart;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Admin;
use App\Notifications\NewOrderNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Notifications\NewOrderForSeller;

use App\Models\Seller;
use Illuminate\Support\Facades\Log;


class OrderController extends Controller
{
    // public function checkout()
    // {
    //     $user = auth()->user();

    //     // الطريقة الآمنة: استدعاء مباشر بدون الاعتماد على العلاقة
    //     $cartItems = \App\Models\Cart::with('product')->where('user_id', $user->id)->get();

    //     if ($cartItems->isEmpty()) {
    //         return redirect()->route('cart.index')->with('error', 'سلتك فارغة.');
    //     }

    //     // حساب السعر والكمية
    //     $totalPrice = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
    //     $quantity = $cartItems->sum('quantity');

    //     $order = \App\Models\Order::create([
    //         'user_id' => $user->id,
    //         'product_id' => $cartItems->first()->product_id,
    //         'quantity' => $quantity,
    //         'total_price' => $totalPrice,
    //         'status' => 'pending',
    //     ]);

    //     foreach ($cartItems as $item) {
    //         \App\Models\OrderItem::create([
    //             'order_id' => $order->id,
    //             'product_id' => $item->product_id,
    //             'price' => $item->product->price,
    //             'quantity' => $item->quantity,
    //             'status' => 'جديد',
    //         ]);

    //         $item->product->increment('sales_count', $item->quantity);
    //     }

    //     \App\Models\Cart::where('user_id', $user->id)->delete();

    //     return redirect()->route('orders.show',  $order->id)->with('success', 'تم إنشاء الطلب بنجاح.');
    // }
    public function checkout()
    {
        $user = auth()->user();
        $cartItems = $user->cartItems;

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'سلتك فارغة.');
        }

        // تصنيف العناصر حسب البائع
        $itemsBySeller = $cartItems->groupBy(fn($item) => $item->product->seller_id);

        foreach ($itemsBySeller as $sellerId => $items) {
            $totalPrice = $items->sum(fn($item) => $item->product->price * $item->quantity);
            $quantity = $items->sum('quantity');

            // إنشاء الطلب للبائع المحدد
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'quantity' => $quantity,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                if (!$item->product || !$item->product_id) {
                    Log::error("عنصر السلة لا يحتوي على منتج صالح. cartItem ID: {$item->id}");
                    continue;
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'status' => 'pending',
                ]);

                // تحديث المبيعات
                $item->product->increment('sales_count', $item->quantity);
            }

            // إرسال إشعار للبائع
            $seller = \App\Models\Seller::find($sellerId);
            if ($seller && $seller->email) {
                $seller->notify(new \App\Notifications\NewOrderForSeller($order, $items));
            }

            // حذف العناصر من السلة بعد إضافتها
            Cart::whereIn('id', $items->pluck('id'))->delete();
        }

        // إشعار الإدارة
        // foreach (\App\Models\Admin::all() as $admin) {
        //     $admin->notify(new \App\Notifications\NewOrderNotification($user));
        // }

        return redirect()->route('orders.index')->with('success', 'تم إنشاء الطلبات بنجاح.');
    }
    public function directOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();
        $product = \App\Models\Product::findOrFail($request->product_id);
        $quantity = $request->quantity;
        $totalPrice = $product->price * $quantity;

        // إنشاء الطلب
        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // عنصر الطلب
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'price' => $product->price,
            'quantity' => $quantity,
            'status' => 'جديد',
        ]);

        // زيادة عدد المبيعات
        $product->increment('sales_count', $quantity);

        // إشعارات للبائع
        $seller = \App\Models\Seller::find($product->seller_id);
        if ($seller && $seller->email) {
            $seller->notify(new \App\Notifications\NewOrderForSeller($order, [$product]));
        }

        // إشعار الإدارة
        foreach (\App\Models\Admin::all() as $admin) {
            $admin->notify(new \App\Notifications\NewOrderNotification($order));
        }

        return redirect()->route('orders.show', $order->id)->with('success', 'تم تنفيذ الطلب المباشر بنجاح.');
    }

    public function index()
    {
        $orders = auth()->user()->orders()->with('orderItems.product')->latest()->paginate(10);
        return view('frontend.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.product.store'])->findOrFail($id);

        // تأكد أن الطلب يخص المستخدم الحالي
        if ($order->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بعرض هذا الطلب.');
        }

        return view('frontend.orders.show', compact('order'));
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

    public function downloadPdf(Order $order)
    {


        $pdf = Pdf::loadView('orders.pdf', compact('order'));
        return $pdf->download('order_' . $order->id . '.pdf');
    }
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // السماح بالحذف فقط إذا لم يتم الدفع
        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('error', 'لا يمكن حذف الطلب بعد الدفع.');
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'تم حذف الطلب بنجاح.');
    }
    public function cancel(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('error', 'لا يمكن التراجع بعد الدفع.');
        }

        if ($order->created_at->diffInMinutes(now()) > 30) {
            return redirect()->back()->with('error', 'انتهت مهلة التراجع عن الطلب.');
        }

        $order->update(['status' => 'canceled']);

        return redirect()->back()->with('success', 'تم التراجع عن الطلب.');
    }
}
