<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Page::updateOrCreate(
            ['slug' => 'home'], // unique key
            [
                'title' => 'Home',
                'meta_description' => 'Welcome to our homepage',
                'is_published' => true,
            ]
        );

        // Optional: other pages
        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About Us',
                'meta_description' => 'About our company',
                'is_published' => true,
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact',
                'meta_description' => 'Contact us',
                'is_published' => true,
            ]
        );
    }
}
