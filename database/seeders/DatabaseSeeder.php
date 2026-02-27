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
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Pelayan',
            'username' => 'pelayan',
            'email' => 'pelayan@gmail.com',
            'role' => 'pelayan',
        ]);

        User::factory()->create([
            'name' => 'Kasir',
            'username' => 'kasir',
            'email' => 'kasir@gmail.com',
            'role' => 'kasir',
        ]);

        User::factory()->create([
            'name' => 'Koki',
            'username' => 'koki',
            'email' => 'koki@gmail.com',
            'role' => 'koki',
        ]);
    }
}
