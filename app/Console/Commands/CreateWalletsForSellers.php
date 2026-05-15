<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Seller;
use App\Models\Wallet;

class CreateWalletsForSellers extends Command
{
    protected $signature = 'wallets:create-for-sellers';
    protected $description = 'إنشاء محافظ للبائعين الذين لا يمتلكون واحدة';

    public function handle(): int
    {
        $sellers = Seller::all();
        $count = 0;

        foreach ($sellers as $seller) {
            if (!$seller->wallet) {
                Wallet::create([
                    'seller_id' => $seller->id,
                    'balance' => 0,
                ]);
                $this->info("تم إنشاء محفظة للبائع ID: {$seller->id}");
                $count++;
            }
        }

        $this->info("تم إنشاء {$count} محفظة جديدة.");
        return Command::SUCCESS;
    }
}
