<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\LeadSource;

class LeadSourceFactory extends Factory
{
    protected $model = LeadSource::class;

    public function definition(): array
    {
        return [
            'source_name' => $this->faker->randomElement([
                'Website', 'Referral', 'Social Media', 'LinkedIn', 
                'Facebook Ads', 'Walk-In', 'Cold Call', 'Email Campaign',
                'Trade Show', 'Partnership'
            ]),
            'description' => $this->faker->sentence(),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}