<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'Zahwa@gmail.com'],
            ['name' => 'Admin PPLG SMKN 4', 'password' => 'password123', 'is_admin' => true]
        );
    }
}
