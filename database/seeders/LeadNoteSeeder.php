<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeadNote;
use App\Models\Lead;
use App\Models\User;

class LeadNoteSeeder extends Seeder
{
    public function run(): void
    {
        $leads = Lead::all();
        $users = User::all();

        if ($leads->isEmpty() || $users->isEmpty()) {
            $this->command->info('No leads or users found. Please run LeadSeeder and UserSeeder first!');
            return;
        }

        foreach($leads as $lead){
            LeadNote::create([
                'lead_id' => $lead->id,
                'user_id' => $users->random()->id,
                'note' => fake()->sentence(12),
            ]);
        }
    }
}