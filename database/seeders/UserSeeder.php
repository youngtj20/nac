<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nac.gov.ng'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@nac.gov.ng'],
            [
                'name' => 'Content Editor',
                'password' => Hash::make('Editor@12345'),
                'role' => 'editor',
                'is_active' => true,
            ]
        );
    }
}
