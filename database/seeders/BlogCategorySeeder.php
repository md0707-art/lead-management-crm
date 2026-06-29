<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'meta_title' => 'Tech Blogs', 'meta_keywords' => 'tech, software', 'meta_description' => 'Latest technology blogs'],
            ['name' => 'Business', 'slug' => 'business', 'meta_title' => 'Business Insights', 'meta_keywords' => 'business, finance', 'meta_description' => 'Business and finance updates'],
            ['name' => 'Health', 'slug' => 'health', 'meta_title' => 'Health Tips', 'meta_keywords' => 'health, wellness', 'meta_description' => 'Health and wellness tips'],
        ];

        foreach ($categories as $cat) {
            BlogCategory::create($cat);
        }
    }
}
