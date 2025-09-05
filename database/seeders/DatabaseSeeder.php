<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Abdullh',
            'email' => 'ba031518@gmail.com',
            'password' => bcrypt('8520a8520'),
        ]);

        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            ServiceSeeder::class,
            PageSeeder::class,
        ]);
    }
}
