<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'phone' => '+99361000000',
            'password' => Hash::make(env('ADMIN_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
            'role' => 'admin',
            'plan' => 'pro',
        ]);

        User::create([
            'name' => 'Moderator User',
            'phone' => '+99365123456',
            'password' => Hash::make('password'),
            'role' => 'moderator',
            'plan' => 'free',
        ]);

        User::create([
            'name' => 'User One',
            'phone' => '+99364123456',
            'password' => Hash::make('password'),
            'role' => 'user',
            'plan' => 'free',
        ]);

        User::create([
            'name' => 'User Two',
            'phone' => '+99363123456',
            'password' => Hash::make('password'),
            'role' => 'user',
            'plan' => 'free',
        ]);
    }
}