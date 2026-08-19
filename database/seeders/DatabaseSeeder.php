<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder
 * --------------
 * Central seeder orchestrator. It calls the smaller seeders that populate
 * app_users, travelers, requests, orders, payments, contents and analytics
 * demo data used by the JASTIP mockup. Running `php artisan db:seed`
 * will execute the list below.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run custom seeders to populate JASTIP data
        $this->call([
            \Database\Seeders\AppUsersTableSeeder::class,
            \Database\Seeders\TravelersTableSeeder::class,
            \Database\Seeders\RequestsTableSeeder::class,
            \Database\Seeders\OrdersTableSeeder::class,
            \Database\Seeders\PaymentsTableSeeder::class,
            \Database\Seeders\ContentsTableSeeder::class,
            \Database\Seeders\AnalyticsSeeder::class,
        ]);
    }
}
