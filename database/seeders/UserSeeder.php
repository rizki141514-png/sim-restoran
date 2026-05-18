<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@restoran.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Kasir Utama',
                'email'    => 'kasir@restoran.com',
                'password' => Hash::make('password'),
                'role'     => 'kasir',
            ],
            [
                'name'     => 'Pelayan Area 1',
                'email'    => 'pelayan@restoran.com',
                'password' => Hash::make('password'),
                'role'     => 'pelayan',
            ]
        ];

        foreach ($users as $user) {
            User::firstOrCreate(['email' => $user['email']], $user);
        }
    }
}
