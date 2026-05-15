<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentShop;
use App\Models\Store;

class PaymentShopController extends Controller
{
    public function index()
    {
        $payments = PaymentShop::with('store')->latest()->paginate(20);
        return view('admin.subscriptions.index', compact('payments'));
    }

    public function approve($id)
    {
        $payment = PaymentShop::findOrFail($id);
        $payment->status = 'approved';
        $payment->save();

        // تحديث اشتراك المتجر
        $payment->store->update([
            'subscription_paid_at' => now(),
        ]);

        return back()->with('success', 'تمت الموافقة على الاشتراك.');
    }

    public function reject($id)
    {
        $payment = PaymentShop::findOrFail($id);
        $payment->status = 'rejected';
        $payment->save();

        return back()->with('success', 'تم رفض الاشتراك.');
    }
}
