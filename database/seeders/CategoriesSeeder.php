<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('categories')->insert([
            [
                'cate_name' => 'Energy Drinks',
                'description' => 'All kinds of drinks',
            ],
            [
                'cate_name' => 'Coffee',
                'description' => 'All kinds of Coffee',
            ]
        ]);
    }
}
