<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(
            ['name' => 'Administrador'],
            ['description' => 'Acceso completo al sistema']
        );

        Role::firstOrCreate(
            ['name' => 'Vendedor'],
            ['description' => 'Gestiona ventas']
        );
    }
}
