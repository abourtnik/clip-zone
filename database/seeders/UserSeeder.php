<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::factory()
            ->admin()
            ->withDefaultPlaylists()
            ->create([
                'username' => 'admin',
                'password' => 'admin',
            ]);

        // Basic users
        User::factory(4)
            ->withDefaultPlaylists()
            ->create();

    }
}
