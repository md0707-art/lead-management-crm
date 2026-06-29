<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\User;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        // Make sure we have some sources, statuses, and users first
        $sources = LeadSource::all();
        $statuses = LeadStatus::all();
        $users = User::all();

        if ($sources->isEmpty() || $statuses->isEmpty() || $users->isEmpty()) {
            $this->command->info('Please run LeadSourceSeeder, LeadStatusSeeder, and UserSeeder first!');
            return;
        }

        Lead::factory()->count(20)->create();
    }
}