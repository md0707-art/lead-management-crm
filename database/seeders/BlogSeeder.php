<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $techCategory = BlogCategory::where('slug', 'technology')->first();

        Blog::create([
            'category_id' => $techCategory->id,
            'title' => 'The Future of AI',
            'slug' => Str::slug('The Future of AI'),
            'excerpt' => 'AI is transforming industries...',
            'content' => 'Full blog content goes here...',
            'meta_title' => 'Future of AI',
            'meta_keywords' => 'AI, Future, Technology',
            'meta_description' => 'An insight into the future of artificial intelligence.',
            'status' => 1,
            'created_by' => 1,
            'published_at' => now()
        ]);
    }
}
