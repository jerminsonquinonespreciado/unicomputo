<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@unicomputo.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('Admin12345'),
                'email_verified_at' => now(),
            ]
        );
    }
}
