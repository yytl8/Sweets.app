<?php

namespace Database\Seeders;

use App\Models\Seller;
use App\Models\Wallet;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    public function run(): void
    {
        // أنشئ محفظة لكل بائع موجود
        $sellers = Seller::all();

        foreach ($sellers as $seller) {
            Wallet::updateOrCreate(
                ['seller_id' => $seller->id],
                [
                    'user_id' => null, // هذا ضروري لتجاوز خطأ user_id
                    'balance' => 0,
                ]
            );
        }
    }
}
