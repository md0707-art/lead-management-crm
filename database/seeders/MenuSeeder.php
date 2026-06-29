<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            ['name' => 'Sidebar', 'status' => 1],
            ['name' => 'Topbar',  'status' => 1],
            ['name' => 'Footer',  'status' => 1],
        ];

        foreach ($menus as $menu) {
            Menu::create([
                'name'        => $menu['name'],
                'status'      => $menu['status'],
                'created_by'  => null,
                'updated_by'  => null,
            ]);
        }

    }
}
