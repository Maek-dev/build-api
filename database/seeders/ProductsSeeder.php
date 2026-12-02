<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'pro_name' => 'Coca Cola',
                'price' => 1.50,
                'cate_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pro_name' => 'Pepsi',
                'price' => 1.00,
                'cate_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pro_name' => 'Ice Latte',
                'price' => 1.50,
                'cate_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pro_name' => 'Cappuccino',
                'price' => 3.00,
                'cate_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
