<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Seller;
use App\Models\PaymentShop;
use Illuminate\Support\Facades\Log;

class ChargeSellersSubscription extends Command
{
    protected $signature = 'subscriptions:charge';
    protected $description = 'خصم اشتراك المتجر الشهري تلقائيًا من رصيد البائع';

    public function handle()
    {
        $amount = 50.00; // قيمة الاشتراك الشهري

        $sellers = Seller::with('user.wallet', 'store')->get();

        foreach ($sellers as $seller) {
            $wallet = $seller->user->wallet;

            if ($wallet && $wallet->balance >= $amount) {
                // خصم المبلغ
                $wallet->decrement('balance', $amount);

                // إنشاء سجل الدفع
                PaymentShop::create([
                    'store_id' => $seller->store->id,
                    'amount' => $amount,
                    'payment_method' => 'wallet',
                    'status' => 'completed',
                ]);

                $this->info("تم خصم $amount ر.س من {$seller->user->name}");
            } else {
                Log::warning("رصيد غير كافٍ للبائع {$seller->id}");
            }
        }

        return 0;
    }
}
