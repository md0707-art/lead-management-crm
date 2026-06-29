<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
        $this->call([
            LoginSeeder::class,
            PartySeeder::class,
            RoleSeeder::class,
            CommunicationTemplateSeeder::class,
            MenuSeeder::class,
            MenuItemSeeder::class,
            
            
            LeadSourceSeeder::class,    
            LeadStatusSeeder::class,     
            LeadSeeder::class,           
            LeadContactSeeder::class,   
            LeadNoteSeeder::class,       
            // LeadActivitySeeder::class,  
            // LeadAssignmentSeeder::class, 
        ]);
    }
}