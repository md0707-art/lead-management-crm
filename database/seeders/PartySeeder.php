<?php

namespace Database\Seeders;

use App\Models\Party;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 20) as $i) {
            Party::create([
                'document_number'=>'100',
                'code'=>'P100',
                'first_name'  => fake()->firstName,
                'middle_name' => rand(0, 1) ? fake()->firstName : null,
                'last_name'   => fake()->lastName,
                'email'       => fake()->unique()->safeEmail,
                'phone'       => fake()->numerify('98########'),
                'source'      => fake()->randomElement(['Referral', 'Facebook', 'Website', 'Instagram']),
                'city'        => fake()->city,
                'country'     => fake()->country,
                'status'      => rand(0, 1),
                'subscribed'  => rand(0, 1),
                'created_by'  => null,
                'updated_by'  => null,
            ]);
        }
    }
}
