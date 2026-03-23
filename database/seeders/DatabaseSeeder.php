<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::factory()->count(1)->state([
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123')
        ])->create();

        User::factory()->count(5)->create();

        Category::factory()->count(5)->create();
    }
}
