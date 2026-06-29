<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Lead;

class LeadActivityFactory extends Factory
{
    public function definition(): array
    {
        $activityTypes = ['Call', 'Email', 'Meeting', 'Demo', 'Follow-up'];

        return [
            'lead_id' => Lead::factory(),
            'activity_type' => $this->faker->randomElement($activityTypes),
            'activity_date' => $this->faker->date(),
            'remarks' => $this->faker->sentence(),
            'next_followup_date' => $this->faker->optional()->date(),
        ];
    }
}