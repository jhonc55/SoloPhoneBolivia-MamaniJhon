<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [

            ['name'=>'Samsung','country'=>'Corea del Sur'],

            ['name'=>'Apple','country'=>'Estados Unidos'],

            ['name'=>'Xiaomi','country'=>'China'],

            ['name'=>'Motorola','country'=>'Estados Unidos'],

            ['name'=>'Honor','country'=>'China'],

            ['name'=>'Huawei','country'=>'China'],

            ['name'=>'JBL','country'=>'Estados Unidos'],

            ['name'=>'Baseus','country'=>'China'],

        ];

        foreach ($brands as $brand) {

            Brand::updateOrCreate(
                ['name' => $brand['name']],
                $brand
            );

        }
    }
}