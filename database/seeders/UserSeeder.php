<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kliksolusi.id'],
            [
                'name' => 'Admin KlikSolusi',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'relawan@kliksolusi.id'],
            [
                'name' => 'Andika Octavianto',
                'password' => Hash::make('password'),
                'role' => 'volunteer',
                'is_active' => true,
            ]
        );
    }
}
