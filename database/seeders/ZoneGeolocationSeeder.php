<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Zone;

class ZoneGeolocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $zones = [
            [
                'name' => 'Mumbai',
                'area' => 'Mumbai Metropolitan Region',
                'latitude' => 19.0760,
                'longitude' => 72.8777,
                'radius' => 50
            ],
            [
                'name' => 'Delhi',
                'area' => 'Delhi NCR',
                'latitude' => 28.7041,
                'longitude' => 77.1025,
                'radius' => 50
            ],
            [
                'name' => 'Bangalore',
                'area' => 'Bangalore Urban District',
                'latitude' => 12.9716,
                'longitude' => 77.5946,
                'radius' => 50
            ],
            [
                'name' => 'Chennai',
                'area' => 'Chennai Metropolitan Area',
                'latitude' => 13.0827,
                'longitude' => 80.2707,
                'radius' => 50
            ],
            [
                'name' => 'Kolkata',
                'area' => 'Kolkata Metropolitan Area',
                'latitude' => 22.5726,
                'longitude' => 88.3639,
                'radius' => 50
            ],
            [
                'name' => 'Hyderabad',
                'area' => 'Hyderabad Metropolitan Region',
                'latitude' => 17.3850,
                'longitude' => 78.4867,
                'radius' => 50
            ],
            [
                'name' => 'Pune',
                'area' => 'Pune Metropolitan Region',
                'latitude' => 18.5204,
                'longitude' => 73.8567,
                'radius' => 40
            ],
            [
                'name' => 'Ahmedabad',
                'area' => 'Ahmedabad Metropolitan Region',
                'latitude' => 23.0225,
                'longitude' => 72.5714,
                'radius' => 40
            ],
            [
                'name' => 'Jaipur',
                'area' => 'Jaipur Metropolitan Region',
                'latitude' => 26.9124,
                'longitude' => 75.7873,
                'radius' => 40
            ],
            [
                'name' => 'Surat',
                'area' => 'Surat Metropolitan Region',
                'latitude' => 21.1702,
                'longitude' => 72.8311,
                'radius' => 40
            ]
        ];

        foreach ($zones as $zoneData) {
            Zone::updateOrCreate(
                ['name' => $zoneData['name']],
                $zoneData
            );
        }

        $this->command->info('Zone geolocation data seeded successfully!');
    }
}
