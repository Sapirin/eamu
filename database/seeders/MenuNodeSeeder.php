<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuNode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuNodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create main menu (if not exist)
        $menu = Menu::where('name', 'main')->firstOrFail();

        // 2. TOP LEVEL
        $home = MenuNode::create([
            'menu_id' => $menu->id,
            'title' => 'Home',
            'url' => '/',
            'sort_order' => 1,
        ]);

        $about = MenuNode::create([
            'menu_id' => $menu->id,
            'title' => 'About Us',
            'url' => '/about',
            'sort_order' => 2,
        ]);

        $programs = MenuNode::create([
            'menu_id' => $menu->id,
            'title' => 'Programs',
            'url' => '/program',
            'sort_order' => 3,
        ]);

        $academic = MenuNode::create([
            'menu_id' => $menu->id,
            'title' => 'Academic',
            'url' => '/academic',
            'sort_order' => 4,
        ]);

        $partners = MenuNode::create([
            'menu_id' => $menu->id,
            'title' => 'Partners',
            'url' => '/partners',
            'sort_order' => 5,
        ]);

        MenuNode::create([
            'menu_id' => $menu->id,
            'title' => 'News',
            'url' => '/news',
            'sort_order' => 6,
        ]);

        // 3. ABOUT CHILDREN
        MenuNode::insert([
            [
                'menu_id' => $menu->id,
                'parent_id' => $about->id,
                'title' => 'About EAMU',
                'url' => '/about',
                'sort_order' => 1,
            ],
            [
                'menu_id' => $menu->id,
                'parent_id' => $about->id,
                'title' => 'Welcome Address',
                'url' => '/welcome-address',
                'sort_order' => 2,
            ],
            [
                'menu_id' => $menu->id,
                'parent_id' => $about->id,
                'title' => 'Faculty',
                'url' => '/faculty',
                'sort_order' => 3,
            ],
        ]);

        // 4. PROGRAM GROUPS
        $foundation = MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $programs->id,
            'title' => 'Degree Foundation',
            'url' => null,
            'sort_order' => 1,
        ]);
        // 5.partner children
        MenuNode::insert([
            [
                'menu_id' => $menu->id,
                'parent_id' => $partners->id,
                'title' => 'Internship',
                'url' => '/internship',
                'sort_order' => 1,
            ],
            [
                'menu_id' => $menu->id,
                'parent_id' => $partners->id,
                'title' => 'NGS Learning Partnership',
                'url' => '/ngs-learning-partnership',
                'sort_order' => 2,
            ],
            [
                'menu_id' => $menu->id,
                'parent_id' => $partners->id,
                'title' => 'Industry Partners',
                'url' => '/industry-partners',
                'sort_order' => 3,
            ],
            [
                'menu_id' => $menu->id,
                'parent_id' => $partners->id,
                'title' => 'University Partners',
                'url' => '/university-partners',
                'sort_order' => 3,
            ],
        ]);
        $bachelor = MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $programs->id,
            'title' => 'Bachelor Degrees',
            'url' => null,
            'sort_order' => 2,
        ]);
        $career_placement_center = MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $partners->id,
            'title' => 'Career placement center',
            'url' => '/career-placement-center',
            'sort_order' => 3,
        ]);
        //career_placement_center child
        MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $career_placement_center->id,
            'title' => 'Career opportunity',
            'url' => '/career-opportunity',
            'sort_order' => 1,
        ]);

        $master = MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $programs->id,
            'title' => 'Master Degrees',
            'url' => null,
            'sort_order' => 3,
        ]);

        // 5. FOUNDATION CHILDREN
        MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $foundation->id,
            'title' => 'English Preparatory',
            'url' => '/english-class-preparatory',
            'sort_order' => 1,
        ]);

        // 6. BACHELOR CHILDREN
        $bachelors = [
            ['Accounting', '/accounting'],
            ['Accounting & Finance', '/accounting-finance'],
            ['Business Info Systems', '/business-information-systems'],
            ['Business Management', '/business-management'],
            ['Economics', '/economics'],
            ['Finance', '/finance'],
            ['Hospitality & Tourism', '/hospitality-tourism-management'],
            ['International Business', '/international-business'],
            ['Logistics & Supply Chain', '/logistics-supply-chain-management'],
            ['Marketing', '/marketing'],
        ];

        foreach ($bachelors as $i => [$title, $url]) {
            MenuNode::create([
                'menu_id' => $menu->id,
                'parent_id' => $bachelor->id,
                'title' => $title,
                'url' => $url,
                'sort_order' => $i + 1,
            ]);
        }

        // 7. MASTER CHILDREN
        MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $master->id,
            'title' => 'MBA Global Business',
            'url' => '/mba-global-business',
            'sort_order' => 1,
        ]);

        MenuNode::create([
            'menu_id' => $menu->id,
            'parent_id' => $master->id,
            'title' => 'MBA Leadership',
            'url' => '/mba-leadership',
            'sort_order' => 2,
        ]);

        // 8. ACADEMIC CHILDREN
        MenuNode::insert([
            ['menu_id' => $menu->id, 'parent_id' => $academic->id, 'title' => 'Academic Calendar', 'url' => '/academic-calendar', 'sort_order' => 1],
            ['menu_id' => $menu->id, 'parent_id' => $academic->id, 'title' => 'Study Exchange', 'url' => '/study-exchange', 'sort_order' => 2],
            ['menu_id' => $menu->id, 'parent_id' => $academic->id, 'title' => 'Scholarship', 'url' => '/scholarship', 'sort_order' => 3],
            ['menu_id' => $menu->id, 'parent_id' => $academic->id, 'title' => 'Alumni', 'url' => '/alumni', 'sort_order' => 4],
        ]);
    }
}
