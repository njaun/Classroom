<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@classroom.test',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Teacher
        User::create([
            'name'     => 'Teacher Smith',
            'email'    => 'teacher@classroom.test',
            'password' => Hash::make('password'),
            'role'     => 'teacher',
        ]);

        // Student
        User::create([
            'name'     => 'Student Jones',
            'email'    => 'student@classroom.test',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);
    }
}
