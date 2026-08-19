<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * RequestsTableSeeder
 * -------------------
 * Seeds demo requests representing the items shown in the mockup screenshot:
 * - Sony PS5 from Tokyo
 * - Skincare set from Seoul
 * - AirPods Pro from Tokyo
 *
 * These sample rows enable the front-end table and matching flows to show
 * realistic content during development.
 */
class RequestsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('requests')->insert([
            [
                'user_id' => 2, // Budi Pembeli
                'title' => 'Sony PS5 from Tokyo',
                'description' => 'Request for a Sony PS5, local stock in Tokyo. Prefer bundle.',
                'country' => 'Japan',
                'city' => 'Tokyo',
                'budget' => 499.00,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'title' => 'Skincare set from Seoul',
                'description' => 'Full skincare routine set from a Korean brand.',
                'country' => 'South Korea',
                'city' => 'Seoul',
                'budget' => 120.00,
                'status' => 'canceled',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'title' => 'AirPods Pro from Tokyo',
                'description' => 'Genuine Apple AirPods Pro (gen2) from Tokyo store.',
                'country' => 'Japan',
                'city' => 'Tokyo',
                'budget' => 199.00,
                'status' => 'inprogress',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
