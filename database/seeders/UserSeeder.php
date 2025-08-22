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
        User::updateOrCreate(
            ['email' => 'test@example.com'], // 条件
            [
                'name' => 'テストユーザー',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sample@example.com'],
            [
                'name' => 'サンプルユーザー',
                'password' => Hash::make('sample123'),
            ]
        );
    }
}

