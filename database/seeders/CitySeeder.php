<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'Jakarta',
            'Bandung',
            'Surabaya',
            'Semarang',
            'Yogyakarta',
            'Malang',
            'Depok',
            'Bekasi',
            'Tangerang',
            'Bogor',
        ];

        foreach ($cities as $city) {
            City::firstOrCreate(
                ['slug' => Str::slug($city)],
                [
                    'name'  => $city,
                    'image' => null, // thumbnail kota (opsional)
                ]
            );
        }
    }
}
