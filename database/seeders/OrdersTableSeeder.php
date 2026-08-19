<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * OrdersTableSeeder
 * -----------------
 * Defensive seeder that inserts a demo order tied to the first request.
 * It inspects the orders table columns and writes only compatible fields
 * so it can run safely in different environments.
 */
class OrdersTableSeeder extends Seeder
{
    public function run(): void
    {
        $cols = \Schema::getColumnListing('orders');
        $row = [];
        if (in_array('request_id', $cols)) $row['request_id'] = 1;
        if (in_array('traveler_id', $cols)) $row['traveler_id'] = 1;
        if (in_array('total', $cols)) $row['total'] = 499.00;
        if (in_array('status', $cols)) $row['status'] = 'created';
        // set item name if schema expects it (e.g., nama_barang)
        if (in_array('nama_barang', $cols)) {
            $title = DB::table('requests')->where('id',1)->value('title');
            $row['nama_barang'] = $title ?: 'Item';
        }
        if (in_array('created_at', $cols)) $row['created_at'] = now();
        if (in_array('updated_at', $cols)) $row['updated_at'] = now();
        if (!empty($row)) {
            try { DB::table('orders')->insert($row); } catch (\Throwable $e) { /* ignore non-critical insert errors during seeding */ }
        }
    }
}
