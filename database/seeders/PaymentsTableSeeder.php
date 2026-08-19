<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * PaymentsTableSeeder
 * -------------------
 * Seeds a demo payment record matching the seeded order. This helps the
 * payment UI and test flows display realistic values during development.
 */
class PaymentsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payments')->insert([
            [
                'order_id' => 1,
                'amount' => 499.00,
                'method' => 'bank_transfer',
                'status' => 'pending',
                'paid_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
