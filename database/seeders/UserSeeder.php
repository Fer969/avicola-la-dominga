<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@ladominga.com.co'],
            [
                'name' => 'Administrador La Dominga',
                'password' => Hash::make('LaD0minga2026!'),
                'role' => 'admin'
            ]
        );
    }
}
