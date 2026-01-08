<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Membuat User dengan Role Admin
        $admin = User::updateOrCreate(
            ['email' => 'firmanmaulanastmik@gmail.com'],
            [
            'name' => 'Firman Maulana',
            'password' => '12345', // Ganti dengan password yang aman
            'role' => 'admin',
            ]
        );

        // Membuat User dengan Role User
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
            'name' => 'Regular User',
            'password' => 'password', // Ganti dengan password yang aman
            'role' => 'user',
            ]
        );

        // Menetapkan Role ke User
        $admin->assignRole('admin'); // Memberikan role admin
        $user->assignRole('user');   // Memberikan role user
    }
}
