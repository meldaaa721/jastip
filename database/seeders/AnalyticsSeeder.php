<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * AnalyticsSeeder
 * ---------------
 * Lightweight event records to help the analytics panel show sample data.
 * The table is intentionally minimal and non-critical to core app flows.
 */
class AnalyticsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('analytics_events')->insert([
            ['event_type' => 'request_created', 'meta' => json_encode(['request_id'=>1]), 'created_at'=>now(), 'updated_at'=>now()],
            ['event_type' => 'traveler_registered', 'meta' => json_encode(['traveler_id'=>1]), 'created_at'=>now(), 'updated_at'=>now()],
        ]);
    }
}
