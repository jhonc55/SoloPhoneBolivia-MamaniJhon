<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([

            [
                'name' => 'Celulares',
                'description' => 'Smartphones nuevos y reacondicionados',
            ],

            [
                'name' => 'Fundas',
                'description' => 'Fundas protectoras',
            ],

            [
                'name' => 'Cargadores',
                'description' => 'Cargadores originales',
            ],

            [
                'name' => 'Audífonos',
                'description' => 'Audífonos inalámbricos y con cable',
            ],

            [
                'name' => 'Smartwatch',
                'description' => 'Relojes inteligentes',
            ],

        ]);
    }
}