<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentCategory;

class PaymentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentCategory::insert([
            ['category_name' => 'transfer'],
            ['category_name' => 'Loan'],
            ['category_name' => 'Salary'],
            ['category_name' => 'Gift'],
        ]);
    }
}
