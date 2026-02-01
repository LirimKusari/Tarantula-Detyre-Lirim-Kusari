<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder{
    use WithoutModelEvents;

    public function run(): void{
        User::factory()->create([
            'name'  => 'Admin User',
            'email' => 'admin@example.com',
            'role'  => UserRole::Admin,
            'email_verified_at' => now(),
        ]);

        User::factory()->create([
            'name'  => 'Professor User',
            'email' => 'professor@example.com',
            'role'  => UserRole::Professor,
            'email_verified_at' => now(),
        ]);

        User::factory()->create([
            'name'  => 'Student User',
            'email' => 'student@example.com',
            'role'  => UserRole::Student,
            'email_verified_at' => now(),
        ]);
    }
}
