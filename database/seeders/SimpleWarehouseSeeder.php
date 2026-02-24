<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimpleWarehouseSeeder extends Seeder
{
    public function run(): void
    {
        // Create single warehouse
        DB::table('warehouse')->insert([
            'name' => 'Gudang Utama',
            'address' => 'Jl. Gudang No. 123, Jakarta',
            'phone' => '021-12345678',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
