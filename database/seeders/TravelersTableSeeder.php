<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * TravelersTableSeeder
 * --------------------
 * Seeds a demo traveler (Siti) used in the mockup. The seeder writes
 * minimal traveler profile data to simulate traveler matching.
 */
class TravelersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('travelers')->insert([
            [
                'user_id' => 3, // Siti Traveler
                'display_name' => 'Siti - Tokyo Expert',
                'home_country' => 'Japan',
                'city' => 'Tokyo',
                'active' => 1,
                'rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
