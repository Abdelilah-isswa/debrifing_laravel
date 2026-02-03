<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'firstname' => 'Admin',
            'lastname' => 'User',
            'email' => 'admin@example.com',
            'password' => Hash::make('aa'), 
            'role' => 'Admin'
        ]);

        // Formateur
        User::create([
            'firstname' => 'John',
            'lastname' => 'Formateur',
            'email' => 'formateur@example.com',
            'password' => Hash::make('aa'),
            'role' => 'Formateur'
        ]);

        // Apprenant (Student)
        User::create([
            'firstname' => 'Jane',
            'lastname' => 'Student',
            'email' => 'student@example.com',
            'password' => Hash::make('aa'),
            'role' => 'Apprenant'
        ]);
    }
}
