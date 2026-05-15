<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seller;
use App\Models\Wallet;

class CreateWalletsForExistingSellersSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = Seller::all();

        foreach ($sellers as $seller) {
            if (!$seller->wallet) {
                Wallet::create([
                    'seller_id' => $seller->id,
                    'balance' => 0,
                ]);

                $this->command->info("Wallet created for seller ID: {$seller->id}");
            }
        }

        $this->command->info("Completed wallet creation for existing sellers.");
    }
}
