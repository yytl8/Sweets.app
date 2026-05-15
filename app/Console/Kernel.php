<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Seller;
use App\Models\PaymentShop;
use App\Models\Wallet;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $sellers = \App\Models\Seller::with(['wallet', 'store.subscription'])->get();

            foreach ($sellers as $seller) {
                $wallet = $seller->wallet;
                $store = $seller->store;
                if (!$wallet || !$store || !$store->subscription) continue;

                $subscription = $store->subscription;
                $price = $subscription->price;

                if (!$store->subscription_paid_at || now()->diffInDays($store->subscription_paid_at) >= 30) {
                    if ($wallet->balance >= $price) {
                        DB::beginTransaction();
                        try {
                            $wallet->decrement('balance', $price);
                            $adminWallet = \App\Models\Wallet::whereNull('user_id')->whereNull('seller_id')->first();
                            if ($adminWallet) {
                                $adminWallet->increment('balance', $price);
                            }
                            \App\Models\PaymentShop::create([
                                'store_id' => $store->id,
                                'amount' => $price,
                                'payment_method' => 'wallet',
                                'status' => 'completed',
                            ]);
                            $store->update([
                                'subscription_paid_at' => now(),
                                'failed_payments' => 0, // إعادة التصفير عند النجاح
                            ]);
                            DB::commit();
                        } catch (\Exception $e) {
                            DB::rollBack();
                            Log::error('Subscription auto-renew failed for seller ID: ' . $seller->id);
                        }
                    } else {
                        Log::info("رصيد غير كافٍ لتجديد اشتراك البائع: {$seller->id}");
                        $seller->notify(new \App\Notifications\SubscriptionRenewalFailed());

                        $store->increment('failed_payments');

                        if ($store->failed_payments >= 3) {
                            $store->update(['is_active' => false]);
                            $seller->notify(new \App\Notifications\StoreSuspended());
                        }
                    }
                }
            }
        })->daily();
    }

    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
