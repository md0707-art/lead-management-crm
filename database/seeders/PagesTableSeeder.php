<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example: Top-level pages
        $home = Page::create([
            'created_by'       => 1,
            'status'           => 1,
            'parent_id'        => null,
            'title'            => 'Home',
            'slug'             => 'home',
            'url'              => '/',
            'content'          => '<h1>Welcome to our CMS</h1>',
            'meta_title'       => 'Home - My CMS',
            'meta_keywords'    => 'home, cms, website',
            'meta_description' => 'This is the homepage of our CMS website.'
        ]);

        $about = Page::create([
            'created_by'       => 1,
            'status'           => 1,
            'parent_id'        => null,
            'title'            => 'About Us',
            'slug'             => 'about-us',
            'url'              => '/about-us',
            'content'          => '<h1>About Our Company</h1>',
            'meta_title'       => 'About Us - My CMS',
            'meta_keywords'    => 'about us, company info',
            'meta_description' => 'Learn more about our company.'
        ]);

        $contact = Page::create([
            'created_by'       => 1,
            'status'           => 1,
            'parent_id'        => null,
            'title'            => 'Contact',
            'slug'             => 'contact',
            'url'              => '/contact',
            'content'          => '<h1>Contact Us</h1>',
            'meta_title'       => 'Contact - My CMS',
            'meta_keywords'    => 'contact, support',
            'meta_description' => 'Get in touch with us.'
        ]);
    }
}
