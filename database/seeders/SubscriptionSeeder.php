<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {

        DB::table('subscriptions')->insert([
            [
                'name' => 'اشتراك أساسي',
                'price' => 5000,
                'duration' => 'شهري',
                'features' => json_encode([
                    'عدد منتجات محدود',
                    'دعم فني عبر البريد فقط',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'اشتراك متقدم',
                'price' => 10000,
                'duration' => 'شهري',
                'features' => json_encode([
                    'عدد منتجات غير محدود',
                    'إحصائيات المبيعات',
                    'دعم فني مباشر',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'اشتراك احترافي',
                'price' => 20000,
                'duration' => 'شهري',
                'features' => json_encode([
                    'كل المميزات',
                    'دعم مخصص',
                    'تقارير دورية',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
