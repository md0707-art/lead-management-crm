<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Enquiry::insert([
            [
                'name' => 'John Doe',
                'mobile' => '9876543210',
                'email' => 'john@example.com',
                'message' => 'I want more info about your services.',
                'enquiry_type' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'mobile' => '9123456789',
                'email' => 'jane@example.com',
                'message' => 'I have an issue with my order.',
                'enquiry_type' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
