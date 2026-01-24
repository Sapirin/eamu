<?php

namespace Database\Seeders;

use App\Models\Menu;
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
        $menu = Menu::where('name', 'main')->firstOrFail();

        $items = [
            ['title' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['title' => 'Courses', 'url' => '/courses', 'sort_order' => 2],
            ['title' => 'News', 'url' => '/news', 'sort_order' => 3],
            ['title' => 'About', 'url' => '/about', 'sort_order' => 4],
            ['title' => 'Contact', 'url' => '/contact', 'sort_order' => 5],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(
                [
                    'menu_id' => $menu->id,
                    'title' => $item['title'],
                ],
                [
                    'url' => $item['url'],
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
