<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeadStatus;

class LeadStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'status_name' => 'New',
                'description' => 'New lead status',
                'color' => '#007bff',
                'is_active' => true
            ],
            [
                'status_name' => 'Contacted',
                'description' => 'Contacted lead status',
                'color' => '#28a745',
                'is_active' => true
            ],
            [
                'status_name' => 'Qualified',
                'description' => 'Qualified lead status',
                'color' => '#17a2b8',
                'is_active' => true
            ],
            [
                'status_name' => 'Converted',
                'description' => 'Converted lead status',
                'color' => '#20c997',
                'is_active' => true
            ],
            [
                'status_name' => 'Lost',
                'description' => 'Lost lead status',
                'color' => '#dc3545',
                'is_active' => true
            ],
        ];
       
        foreach($statuses as $status) {
            LeadStatus::create($status);
        }
    }
}