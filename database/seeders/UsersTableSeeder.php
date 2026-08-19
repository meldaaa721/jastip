<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * UsersTableSeeder
 * ----------------
 * Defensive seeder that inspects the existing users table and inserts
 * compatible fields only. This avoids breaking environments where the
 * users table schema differs from this project's expectations.
 */
class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Determine which columns exist in the current users table and insert only compatible fields
        $columns = \Schema::getColumnListing('users');

        $records = [];

        $base = [
            'email_verified_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $users = [
            ['name'=>'Admin Alex','email'=>'admin@example.com','password_plain'=>'password','role'=>'admin','phone'=>'081234567890'],
            ['name'=>'Budi Pembeli','email'=>'budi@example.com','password_plain'=>'secret123','role'=>'buyer','phone'=>'081111111111'],
            ['name'=>'Siti Traveler','email'=>'siti@example.com','password_plain'=>'secret123','role'=>'traveler','phone'=>'082222222222'],
        ];

        foreach ($users as $u) {
            $row = [];
            // map simple fields if columns exist
            foreach (['name','email','phone','role'] as $k) {
                if (isset($u[$k]) && in_array($k, $columns)) $row[$k] = $u[$k];
            }

            // username mapping
            if (in_array('username', $columns)) {
                $row['username'] = strtolower(preg_replace('/[^a-z0-9]/','',explode('@',$u['email'])[0] ?? str_replace(' ','',strtolower($u['name']))));
            }

            // password column mapping (support different column names)
            if (in_array('password', $columns)) {
                $row['password'] = Hash::make($u['password_plain'] ?? 'password');
            } elseif (in_array('password_hash', $columns)) {
                $row['password_hash'] = Hash::make($u['password_plain'] ?? 'password');
            } elseif (in_array('passwd', $columns)) {
                $row['passwd'] = Hash::make($u['password_plain'] ?? 'password');
            }

            // add created_at/updated_at if present
            if (in_array('created_at', $columns)) $row['created_at'] = now();
            if (in_array('updated_at', $columns)) $row['updated_at'] = now();

            // ensure email if available
            if (in_array('email', $columns)) $row['email'] = $u['email'];

            $records[] = $row;
        }

        if (!empty($records)) {
            DB::table('users')->insert($records);
        }
    }
}

