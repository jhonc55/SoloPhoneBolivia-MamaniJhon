<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'first_name' => 'Juan',
            'last_name' => 'Perez',
            'ci' => '12345678',
            'phone' => '77777777',
            'email' => 'juan@gmail.com',
            'address' => 'Potosi',
            'status' => true,
        ]);

        Customer::create([
            'first_name' => 'Maria',
            'last_name' => 'Lopez',
            'ci' => '87654321',
            'phone' => '78888888',
            'email' => 'maria@gmail.com',
            'address' => 'Sucre',
            'status' => true,
        ]);
    }
}