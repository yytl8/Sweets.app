<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\PaymentShop;
use App\Models\Wallet;
use App\Models\Store;

class SellerPaymentController extends Controller
{

    public function processSellerSubscription(Store $store)
    {
        $seller = $store->seller;
        $wallet = $seller->user->wallet; // يفترض أن البائع مرتبط بـ User

        $amount = 50.00; // تكلفة الاشتراك

        if (!$wallet || $wallet->balance < $amount) {
            return redirect()->back()->with('error', 'رصيدك غير كافٍ لتجديد الاشتراك.');
        }

        // خصم من المحفظة
        $wallet->decrement('balance', $amount);

        // تسجيل عملية الدفع
        PaymentShop::create([
            'store_id' => $store->id,
            'amount' => $amount,
            'payment_method' => 'wallet',
            'status' => 'completed',
        ]);

        // تحديث الاشتراك
        $store->update(['subscription_paid_at' => now()]);

        return redirect()->route('seller.dashboard')->with('success', 'تم تجديد الاشتراك بنجاح.');
    }
    public function subscribe(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'screenshot' => 'nullable|image|max:2048',
        ]);

        $store = auth()->user()->store;

        // إنشاء سجل دفع الاشتراك
        $payment = \App\Models\PaymentShop::create([
            'store_id' => $store->id,
            'amount' => 100.00, // أو قيمة من config أو قاعدة البيانات
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        // تحديث حالة المتجر لو تريد
        $store->update(['is_active' => false]);

        return back()->with('success', 'تم إرسال طلب الاشتراك، بانتظار تأكيد الإدارة.');
    }

}
