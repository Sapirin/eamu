<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
     

        $this->call([
            MenuSeeder::class,     // 👈 FIRST
            PageSeeder::class,
            MenuItemSeeder::class, // 👈 DEPENDS ON MENUS old
            MenuNodeSeeder::class,  // menu_nodes new
        ]);
    }
}
