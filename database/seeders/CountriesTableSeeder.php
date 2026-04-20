<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
use Illuminate\Support\Facades\DB;

class CountriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'Germany'],
            ['name' => 'France'],
            ['name' => 'United Kingdom'],
            ['name' => 'Italy'],
            ['name' => 'Spain'],
            ['name' => 'Poland'],
            ['name' => 'Romania'],
            ['name' => 'Netherlands'],
            ['name' => 'Belgium'],
            ['name' => 'Greece'],
            ['name' => 'Czech Republic'],
            ['name' => 'Portugal'],
            ['name' => 'Sweden'],
            ['name' => 'Hungary'],
            ['name' => 'Austria'],
            ['name' => 'Switzerland'],
            ['name' => 'Norway'],
            ['name' => 'Denmark'],
            ['name' => 'Finland'],
            ['name' => 'Ireland'],
            ['name' => 'Luxembourg'],
            ['name' => 'Slovakia'],
            ['name' => 'Slovenia'],
            ['name' => 'Croatia'],
            ['name' => 'Bulgaria'],
            ['name' => 'Serbia'],
            ['name' => 'Estonia'],
            ['name' => 'Latvia'],
            ['name' => 'Lithuania'],
            ['name' => 'Malta'],
            ['name' => 'Albania'],
            ['name' => 'Bosnia and Herzegovina'],
            ['name' => 'Kosovo'],
            ['name' => 'Montenegro'],
            ['name' => 'North Macedonia'],
            ['name' => 'Moldova'],
            ['name' => 'Andorra'],
            ['name' => 'Monaco'],
            ['name' => 'San Marino'],
            ['name' => 'Liechtenstein'],
            ['name' => 'Vatican City'],
            ['name' => 'Afghanistan'],
        ];

        DB::table('countries')->insert($countries);
    }
}
