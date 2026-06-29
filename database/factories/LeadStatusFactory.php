<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\LeadStatus;

class LeadStatusFactory extends Factory
{
    public function definition(): array
    {
        $statusColors = [
            'New' => '#007bff',
            'Contacted' => '#28a745', 
            'Qualified' => '#17a2b8',
            'Converted' => '#20c997',
            'Lost' => '#dc3545'
        ];

        $statusName = $this->faker->randomElement(['New', 'Contacted', 'Qualified', 'Converted', 'Lost']);

        return [
            'status_name' => $statusName,
            'description' => $this->faker->sentence(),
            'color' => $statusColors[$statusName] ?? '#6c757d',
            'is_active' => $this->faker->boolean(90),
        ];
    }
}