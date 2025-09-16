<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default Admin user
        User::updateOrCreate(
            ['email' => 'adminMely@gmail.com'],
            [
                'username' => 'adminMely',
                'first_name' => 'Mely',
                'last_name' => 'Quilaton',
                'role' => 'admin',
                'password' => Hash::make('adminMely01'),
                'is_active' => true,
            ]
        );

        // Create default Staff user
        User::updateOrCreate(
            ['email' => 'staffyan@gmail.com'],
            [
                'username' => 'staffYan',
                'first_name' => 'Marianne',
                'last_name' => 'Barbin',
                'role' => 'staff',
                'password' => Hash::make('staffyan07'),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staffchiqn@gmail.com'],
            [
                'username' => 'staffChiq',
                'first_name' => 'Chique',
                'last_name' => 'Cruiz',
                'role' => 'staff',
                'password' => Hash::make('staffchiq01'),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'adminMyra@gmail.com'],
            [
                'username' => 'adminMyra',
                'first_name' => 'Myrajem',
                'last_name' => 'Mapilit',
                'role' => 'admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

    }
}