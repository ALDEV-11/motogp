<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the users table.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin MotoGP™',
            'email' => 'admin@motogp.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Veda Ega Pratama',
            'email' => 'veda@motogp.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Mario Aji Suryo',
            'email' => 'mario@motogp.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
