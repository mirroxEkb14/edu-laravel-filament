<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('app'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'queequeg@gmail.com'],
            [
                'name' => 'Dana Scully',
                'password' => Hash::make('app'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'trust_no1@gmail.com'],
            [
                'name' => 'Fox Mulder',
                'password' => Hash::make('app'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'blackmesa@gmail.com'],
            [
                'name' => 'Gordon Freeman',
                'password' => Hash::make('app'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'ppth@gmail.com'],
            [
                'name' => 'Gregory House',
                'password' => Hash::make('app'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'glados@gmail.com'],
            [
                'name' => 'Caroline',
                'password' => Hash::make('app'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        User::updateOrCreate(
            ['email' => 'nostromo@gmail.com'],
            [
                'name' => 'Ellen Ripley',
                'password' => Hash::make('app'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
