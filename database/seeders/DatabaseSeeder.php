<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'bahaa naser',
                'email' => 'bahaa@gmail.com',
                'password' => 'bahaa123',
            ],
             [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => 'admin123',
            ],
            
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make($admin['password']),
                ]
            );
        }
    }
}
