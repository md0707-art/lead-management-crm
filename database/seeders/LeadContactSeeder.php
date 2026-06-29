<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeadContact;
use App\Models\Lead;

class LeadContactSeeder extends Seeder
{
    public function run(): void
    {
        $leads = Lead::all();

        if ($leads->isEmpty()) {
            $this->command->info('No leads found. Please run LeadSeeder first!');
            return;
        }

        foreach($leads as $lead){
            LeadContact::create([
                'lead_id' => $lead->id,
                'contact_name' => fake()->name(),
                'designation' => fake()->jobTitle(),
                'email' => fake()->safeEmail(),
                'phone' => fake()->phoneNumber(),
                'remarks' => fake()->sentence(),
            ]);
        }
    }
}