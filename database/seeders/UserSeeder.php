<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert default users
        DB::table('users')->insert([
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Field Officer',
                'email' => 'fieldofficer@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Field Officer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Accountant User',
                'email' => 'accountant@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Accountant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Partner User',
                'email' => 'partner@example.com',
                'password' => Hash::make('password123'),
                'role' => 'Partner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
