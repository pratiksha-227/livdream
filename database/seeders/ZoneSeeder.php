<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run()
    {
        $zones = [
            [
                'name' => 'North Zone',
                'code' => 'NORTH',
                'description' => 'Northern region of the country',
                'is_active' => true,
            ],
            [
                'name' => 'South Zone',
                'code' => 'SOUTH',
                'description' => 'Southern region of the country',
                'is_active' => true,
            ],
            [
                'name' => 'East Zone',
                'code' => 'EAST',
                'description' => 'Eastern region of the country',
                'is_active' => true,
            ],
            [
                'name' => 'West Zone',
                'code' => 'WEST',
                'description' => 'Western region of the country',
                'is_active' => true,
            ],
        ];

        foreach ($zones as $zone) {
            Zone::create($zone);
        }
    }
} 