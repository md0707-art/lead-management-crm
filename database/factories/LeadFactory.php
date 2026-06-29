<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\User;

class LeadFactory extends Factory
{
    protected $model = Lead::class;
    
    public function definition(): array
    {
        return [
            'lead_name' => $this->faker->name(),
            'company_name' => $this->faker->company(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'lead_source_id' => LeadSource::inRandomOrder()->first()?->id ?? null,
            'lead_status_id' => LeadStatus::inRandomOrder()->first()?->id ?? null,
            'assigned_to' => User::inRandomOrder()->first()?->id ?? null,
            'created_by' => 1,
            'description' => $this->faker->optional()->paragraph(),
            'expected_value' => $this->faker->optional()->randomFloat(2, 100, 20000),
            'address' => $this->faker->optional()->address(),
            'city' => $this->faker->city(),
            'country' => $this->faker->country(),
        ];
    }
}