<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MoneyStatus;

class MoneyStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MoneyStatus::insert([
            ['status' => 'Pending'],
            ['status' => 'Completed'],
            ['status' => 'Suspended'],
        ]);
    }
}
