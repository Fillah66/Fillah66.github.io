<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Admin1',
                'email' => 'admin1@gmail.com',
                'password' => Hash::make('admin123'), // Sandi awal
            ],
            [
                'name' => 'Admin2',
                'email' => 'admin2@gmail.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'name' => 'Admin Shift Malam',
                'email' => 'admin.malam@gmail.com',
                'password' => Hash::make('admin123'),
            ]
        ];

        foreach ($admins as $admin) {
            User::create($admin);
        }
    }
}
