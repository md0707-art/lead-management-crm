<?php

namespace Database\Seeders;

use App\Models\DocumentSequence;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentSequenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DocumentSequence::create([
            'code' => 'PARTY',
            'prefix' => 'C',
            'format' => '{PREFIX}-{YEAR}-{NUMBER}',
            'current_number' => 0
        ]);

        DocumentSequence::create([
            'code' => 'EMP',
            'prefix' => 'EMP',
            'format' => '{PREFIX}{YEAR}{MONTH}{NUMBER}',
            'current_number' => 0
        ]);
    }
}
