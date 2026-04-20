<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car_status;

class CarStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'in_germany',      'order' => 1],
            ['name' => 'to_poland',       'order' => 2],
            ['name' => 'in_poland',       'order' => 3],
            ['name' => 'shipped',         'order' => 4],
            ['name' => 'in_afghanistan',  'order' => 5],
            ['name' => 'sold',            'order' => 6],
        ];

        foreach ($statuses as $status) {
            Car_status::updateOrCreate(['name' => $status['name']], $status);
        }
    }
}
