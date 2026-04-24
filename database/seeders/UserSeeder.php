<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@perpus.test',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'Petugas Perpustakaan',
                'email' => 'admin2@perpus.test',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'User Demo Aktif',
                'email' => 'user@perpus.test',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => true,
            ],
            [
                'name' => 'Andi Saputra',
                'email' => 'andi@perpus.test',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => true,
            ],
            [
                'name' => 'Rina Maharani',
                'email' => 'rina@perpus.test',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => true,
            ],
            [
                'name' => 'Bayu Kurniawan',
                'email' => 'bayu@perpus.test',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => false,
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@perpus.test',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => false,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                    'role' => $user['role'],
                    'is_active' => $user['is_active'],
                ]
            );
        }
    }
}
