<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'role_id' => 1,
            'name' => 'Administrador',
            'email' => 'admin@solophones.com',
            'password' => '12345678',
        ]);

        User::create([
            'role_id' => 2,
            'name' => 'Vendedor',
            'email' => 'vendedor@solophones.com',
            'password' => '12345678',
        ]);
    }
}