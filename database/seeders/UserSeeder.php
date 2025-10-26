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
        $admin = User::create([
            'name' => 'Firman Maulana',
            'email' => 'firmanmaulanastmik@gmail.com',
            'password' => bcrypt('12345'), // Ganti dengan password yang aman
        ]);

        // Membuat User dengan Role User
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'), // Ganti dengan password yang aman
        ]);

        // Menetapkan Role ke User
        $admin->assignRole('admin'); // Memberikan role admin
        $user->assignRole('user');   // Memberikan role user
    }
}
