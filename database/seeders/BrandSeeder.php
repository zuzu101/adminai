<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cms\Brand;

class BrandSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            ['name' => 'ASUS', 'description' => 'Republic of Gamers & ZenBook Series', 'status' => 1],
            ['name' => 'Acer', 'description' => 'Aspire, Predator & TravelMate Series', 'status' => 1],
            ['name' => 'Lenovo', 'description' => 'ThinkPad, IdeaPad & Legion Series', 'status' => 1],
            ['name' => 'Dell', 'description' => 'Inspiron, XPS & Latitude Series', 'status' => 1],
            ['name' => 'HP', 'description' => 'Pavilion, EliteBook & Omen Series', 'status' => 1],
            ['name' => 'MSI', 'description' => 'Gaming & Creator Series', 'status' => 1],
            ['name' => 'Toshiba', 'description' => 'Satellite & Portege Series', 'status' => 1],
            ['name' => 'Sony', 'description' => 'VAIO Series', 'status' => 1],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
