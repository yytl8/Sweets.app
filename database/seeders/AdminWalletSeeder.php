<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wallet;

class AdminWalletSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = 1; // تأكد من وجود أدمن بهذا ID

        $wallet = Wallet::firstOrCreate(
            ['admin_id' => $adminId],
            [
                'seller_id' => null,
                'user_id' => null,
                'balance' => 0,
            ]
        );

        if ($wallet->wasRecentlyCreated) {
            echo "تم إنشاء محفظة الأدمن بنجاح.\n";
        } else {
            echo "محفظة الأدمن موجودة مسبقًا.\n";
        }
    }
}
