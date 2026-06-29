<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeadSource;

class LeadSourceSeeder extends Seeder
{
    public function run(): void
    {
        $sources = [
            [
                'source_name' => 'Website',
                'description' => 'Website inquiry',
                'is_active' => true
            ],
            [
                'source_name' => 'Referral',
                'description' => 'Referral from existing client',
                'is_active' => true
            ],
            [
                'source_name' => 'Social Media',
                'description' => 'Social media platforms',
                'is_active' => true
            ],
            [
                'source_name' => 'Email Campaign',
                'description' => 'Email marketing campaign',
                'is_active' => true
            ],
            [
                'source_name' => 'Cold Call',
                'description' => 'Cold calling',
                'is_active' => true
            ],
        ];
       
        foreach($sources as $source) {
            LeadSource::create($source);
        }
    }
}