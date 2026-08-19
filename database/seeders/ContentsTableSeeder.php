<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * ContentsTableSeeder
 * -------------------
 * Seeds lightweight CMS content used by the mockup such as the "How JASTIP HUB works"
 * explanatory entry. This allows the front-end panel to pull content dynamically.
 */
class ContentsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contents')->insert([
            [
                'title' => 'How JASTIP HUB works',
                'slug' => 'how-jastip-hub-works',
                'body' => '1. Request Intake\n2. Traveler Matching\n3. Purchase Verification\n4. Shipment Monitoring',
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
