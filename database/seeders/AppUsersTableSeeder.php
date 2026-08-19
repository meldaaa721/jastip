<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * AppUsersTableSeeder
 * -------------------
 * Seeds a small set of demo users into app_users for development.
 * Contains an admin (Admin Alex), a buyer and a traveler account.
 * Passwords are hashed using Hash::make. insertOrIgnore is used so
 * re-running seeds won't fail on duplicates.
 */
class AppUsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('app_users')->insertOrIgnore([
            ['name'=>'Admin Alex','email'=>'admin@jastip.test','password'=>Hash::make('password'),'role'=>'admin','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Budi Pembeli','email'=>'budi@jastip.test','password'=>Hash::make('secret123'),'role'=>'buyer','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Siti Traveler','email'=>'siti@jastip.test','password'=>Hash::make('secret123'),'role'=>'traveler','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
