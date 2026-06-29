<?php

namespace Database\Seeders;

use App\Models\CommunicationLog;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunicationLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        // Fetch sample party and template IDs (assumes they exist)
        $partyIds = \App\Models\Party::pluck('id')->toArray();
        $templateIds = \App\Models\CommunicationTemplate::pluck('id')->toArray();

        if (empty($partyIds) || empty($templateIds)) {
            $this->command->warn('Please seed parties and communication_templates tables first.');
            return;
        }

        foreach (range(1, 10) as $i) {
            CommunicationLog::create([
                'party_id'     => $partyIds[array_rand($partyIds)],
                'template_id'  => $templateIds[array_rand($templateIds)],
                'to'           => fake()->randomElement([
                    fake()->safeEmail(),
                    fake()->numerify('98########'),
                ]),
                'message'      => fake()->sentence(10),
                'status'       => rand(0, 1),
                'sent_at'      => rand(0, 1) ? Carbon::now()->subDays(rand(0, 30)) : null,
            ]);
        }
    }
}
