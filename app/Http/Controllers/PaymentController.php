<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\NewPaymentNotification;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Store;
use App\Models\Seller;
use App\Models\Order;


class PaymentController extends Controller
{
    public function confirm(Request $request)
    {
        $request->validate([
            'method' => 'required|string',
            'reference' => 'required|string',
            'screenshot' => 'nullable|image|max:2048',
        ]);

        $data = [
            'user_id' => Auth::id(),
            'method' => $request->method,
            'reference' => $request->reference,
        ];

        if ($request->hasFile('screenshot')) {
            $data['screenshot'] = $request->file('screenshot')->store('payments', 'public');
        }

        $payment = Payment::create($data);

        // إشعار الأدمن
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewPaymentNotification($payment));
        }

        return redirect()->back()->with('success', 'تم إرسال بيانات الدفع بنجاح، سيتم تأكيدها قريباً.');
    }

    public function createPaymentIntent(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // قيمة الدفع للاشتراك
        $amount = 1000; // 10.00 USD، قم بتعديل المبلغ بناءً على خطتك.

        // إنشاء الدفع
        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'payment_method_types' => ['card'],
        ]);

        return response()->json([
            'clientSecret' => $paymentIntent->client_secret,
        ]);
    }

    public function handlePayment(Request $request)
    {
        // بعد الدفع
        $store = Store::create([
            'name' => $request->name,
            'seller_id' => auth()->id(),
            'subscription_paid_at' => now(),
            'is_active' => true,  // تفعيل المتجر
        ]);

        // تخزين تفاصيل الدفع في جدول المدفوعات
        Payment::create([
            'store_id' => $store->id,
            'amount' => 10.00,  // المبلغ المدفوع
            'payment_method' => 'credit_card',
            'status' => 'completed',
        ]);

        return redirect()->route('seller.dashboard');
    }
    public function walletPay(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        $user = Auth::user();
        $order = Order::findOrFail($request->order_id);

        // تحقق من حالة الدفع
        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('info', 'تم دفع هذا الطلب مسبقًا.');
        }

        // تحقق من وجود محفظة العميل ورصيده كافٍ
        $wallet = $user->wallet;
        if (!$wallet || bccomp($wallet->balance, $order->total_price, 2) < 0) {
            return redirect()->back()->with('error', 'رصيد المحفظة غير كافٍ.');
        }

        // خصم من رصيد العميل
        $wallet->decrement('balance', $order->total_price);

        // الحصول على البائع من المنتج المرتبط بالطلب
        $seller = optional($order->product)->seller;

        if ($seller) {
            // تحقق من وجود محفظة للبائع، وإن لم تكن موجودة يمكن إنشاؤها
            $sellerWallet = $seller->wallet;
            if (!$sellerWallet) {
                $sellerWallet = $seller->wallet()->create(['balance' => 0]);
            }
            // إضافة المبلغ إلى رصيد البائع
            $sellerWallet->increment('balance', $order->total_price);
        }

        // إنشاء سجل الدفع
        Payment::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'method' => 'wallet',
            'reference' => 'WALLET-' . strtoupper(uniqid()),
            'seller_confirmed' => false,
        ]);

        // تحديث حالة الطلب
        $order->update(['payment_status' => 'paid']);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'تم الدفع من المحفظة بنجاح، وتم تحويل المبلغ للبائع.');
    }
}
