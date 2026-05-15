<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class WalletController extends Controller
{

    public function pay(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id']);
        $order = Order::findOrFail($request->order_id);
        $wallet = Auth::user()->wallet;

        if ($order->payment_status === 'مدفوع') {
            return back()->with('error', 'تم دفع هذا الطلب مسبقًا.');
        }

        if ($wallet->balance < $order->total_price) {
            return back()->with('error', 'الرصيد غير كافٍ.');
        }

        $wallet->decrement('balance', $order->total_price);
        // في دالة الدفع
        $order->update([
            'payment_status' => 'paid', // استخدم paid بدلاً من 'مدفوع'
            'paid_at' => now(),
        ]);

        return back()->with('success', 'تمت عملية الدفع من المحفظة بنجاح. يمكنك التراجع خلال 5 دقائق.');
    }
    public function undoPayment(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id']);
        $order = \App\Models\Order::findOrFail($request->order_id);
        $wallet = auth()->user()->wallet;


        // في دالة التراجع
        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'الطلب غير مدفوع.');
        }

        if (!$order->paid_at || now()->diffInMinutes($order->paid_at) > 5) {
            return back()->with('error', 'انتهت مهلة التراجع عن الدفع.');
        }

        // التراجع عن الدفع
        $wallet->increment('balance', $order->total_price);
        $order->update([
            'payment_status' => 'unpaid', // استخدم unpaid بدلاً من 'غير مدفوع'
            'paid_at' => null,
        ]);
        Log::info('Undo Payment called for order: ' . $order->id);


        return back()->with('success', 'تم التراجع عن عملية الدفع.');
    }
    public function index()
    {
        $seller = auth()->guard('seller')->user();
        $wallet = $seller->wallet;
        $transactions = $wallet->transactions()->latest()->get(); // تأكد أن لديك علاقة `transactions`
        return view('seller.wallet.index', compact('wallet', 'transactions'));
    }
    public function topupForm()
    {
        return view('seller.wallet.topup');
    }

    public function topup(Request $request)
    {
        // تحقق من القيمة وأضفها إلى رصيد المحفظة
        $request->validate(['amount' => 'required|numeric|min:1']);

        $seller = auth()->guard('seller')->user();
        $wallet = $seller->wallet;
        $wallet->increment('balance', $request->amount);

        return redirect()->route('seller.wallet.topup')->with('success', 'تمت تعبئة المحفظة بنجاح');
    }
}
