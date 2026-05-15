<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;
use App\Models\Wallet;
use App\Models\PaymentShop;
use Illuminate\Support\Facades\DB;

class SellerSubscriptionController extends Controller
{
    public function index()
    {
        $seller = auth('seller')->user();
        $subscriptions = Subscription::all();
        $store = $seller->store;

        return view('seller.subscriptions.index', compact('subscriptions', 'store'));
    }


    public function choose(Request $request)
    {
        $request->validate([
            'subscription_type_id' => 'required|exists:subscription_types,id',
        ]);

        $store = auth()->user()->store;
        $type = Subscription::find($request->subscription_type_id);

        $store->update([
            'subscription_type' => $type->name
        ]);

        return redirect()->back()->with('success', 'تم اختيار الاشتراك بنجاح');
    }

    public function subscribe($id)
    {
        $seller = auth('seller')->user();
        $subscription = Subscription::findOrFail($id);
        $wallet = $seller->wallet;
        $store = $seller->store;

        if (!$wallet || !$store) {
            return back()->with('error', 'لا يوجد محفظة أو متجر مرتبط.');
        }

        if ($wallet->balance < $subscription->price) {
            return back()->with('error', 'الرصيد غير كافٍ.');
        }

        DB::beginTransaction();
        try {
            // خصم من المحفظة
            $wallet->decrement('balance', $subscription->price);

            // تحويل إلى محفظة الأدمن
            $adminWallet = Wallet::whereNull('user_id')->whereNull('seller_id')->first();
            if ($adminWallet) {
                $adminWallet->increment('balance', $subscription->price);
            }

            // تحديث بيانات المتجر
            $store->update([
                'subscription_id' => $subscription->id,
                'subscription_type' => $subscription->name,
                'subscription_date' => now(),
                'is_subscribed' => true,
                'failed_payments' => 0,
            ]);

            // سجل الدفع
            PaymentShop::create([
                'store_id' => $store->id,
                'amount' => $subscription->price,
                'payment_method' => 'wallet',
                'status' => 'approved',
            ]);

            DB::commit();
            return back()->with('success', 'تم الاشتراك بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
}
