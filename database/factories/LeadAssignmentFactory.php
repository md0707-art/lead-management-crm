<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\LeadAssignment;
use App\Models\Lead;
use App\Models\User;

class LeadAssignmentFactory extends Factory
{
    protected $model = LeadAssignment::class;   

    public function definition(): array
    {
        return [
            'lead_id' => Lead::factory(),
            'user_id' => User::factory(),
            'assigned_by' => User::factory(),
            'assigned_date' => $this->faker->date(),
            'remarks' => $this->faker->sentence(),
        ];
    }
}