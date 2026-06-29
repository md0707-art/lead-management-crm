<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $menu = \App\Models\Menu::first();
        if (!$menu) {
            $this->command->warn('Please seed the menus table first.');
            return;
        }

        // Top-level items
        $dashboard = MenuItem::create([
            'menu_id' => $menu->id,
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'fas fa-tachometer-alt',
            'order' => 1,
            'roles' => json_encode(['ADMIN', 'WAITER', 'CUSTOMER']),
            'status' => 1,
        ]);

        $settings = MenuItem::create([
            'menu_id' => $menu->id,
            'label' => 'Settings',
            'route' => null,
            'icon' => 'fas fa-cogs',
            'order' => 2,
            'roles' => json_encode(['ADMIN']),
            'status' => 1,
        ]);

        // Nested items under Settings
        MenuItem::create([
            'menu_id' => $menu->id,
            'parent_id' => $settings->id,
            'label' => 'User Management',
            'route' => 'users.index',
            'icon' => 'fas fa-users',
            'order' => 1,
            'roles' => json_encode(['ADMIN']),
            'status' => 1,
        ]);

        MenuItem::create([
            'menu_id' => $menu->id,
            'parent_id' => $settings->id,
            'label' => 'Roles & Permissions',
            'route' => 'roles.index',
            'icon' => 'fas fa-user-shield',
            'order' => 2,
            'roles' => json_encode(['ADMIN']),
            'status' => 1,
        ]);
    }
}
