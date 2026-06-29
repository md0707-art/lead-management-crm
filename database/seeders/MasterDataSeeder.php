<?php

// database/seeders/MasterDataSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Insert Master Types
        $types = [
            ['name' => 'Status', 'code' => '100']
        ];

        foreach ($types as $type) {
            $typeId = DB::table('master_data_types')->insertGetId([
                'name' => $type['name'],
                'code' => $type['code'],
                'created_at' => now(),
                'updated_at' => now(),
                'status' => 1,
            ]);

            // Insert Values based on type
            if ($type['code'] == 100) {
                DB::table('master_data_values')->insert([
                    ['type_code' => $type['code'], 'value' => 'InActive', 'code' => 0, 'order' => 1],
                    ['type_code' => $type['code'], 'value' => 'Active', 'code' => 1, 'order' => 2]
                ]);
            }
        }
    }
}

