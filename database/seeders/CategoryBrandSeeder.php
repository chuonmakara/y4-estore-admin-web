<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryBrandSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Smartphones' => ['Apple', 'Samsung', 'Xiaomi', 'Redmi', 'POCO', 'OPPO', 'vivo', 'realme', 'Huawei', 'HONOR', 'OnePlus', 'Google', 'Motorola', 'Nokia'],
            'Laptops' => ['Apple', 'Lenovo', 'HP', 'Dell', 'ASUS', 'Acer', 'MSI', 'Microsoft', 'Huawei', 'Samsung'],
            'Tablets' => ['Apple', 'Samsung', 'Lenovo', 'Xiaomi', 'Huawei', 'HONOR'],
            'Smartwatches' => ['Apple', 'Samsung', 'Garmin', 'Huawei', 'Amazfit', 'Xiaomi', 'Google'],
            'Headphones & Earbuds' => ['Apple', 'Sony', 'JBL', 'Bose', 'Samsung', 'Anker', 'Soundcore', 'Sennheiser', 'Beats'],
            'Speakers' => ['JBL', 'Sony', 'Bose', 'Marshall', 'Harman Kardon', 'Anker', 'Soundcore', 'Samsung'],
            'Gaming' => ['Sony', 'Microsoft', 'Nintendo', 'Logitech', 'Razer', 'SteelSeries', 'Corsair', 'ASUS', 'MSI'],
            'Cameras' => ['Canon', 'Nikon', 'Sony', 'Fujifilm', 'Panasonic', 'GoPro', 'DJI', 'Insta360'],
            'Computer Accessories' => ['Logitech', 'Razer', 'Anker', 'UGREEN', 'Baseus', 'Belkin', 'TP-Link', 'Kingston', 'SanDisk', 'Seagate', 'Western Digital'],
            'Home Electronics' => ['Samsung', 'LG', 'Panasonic', 'Philips', 'TCL', 'Hisense', 'Dyson', 'Xiaomi'],
        ];

        foreach ($catalog as $categoryName => $brandNames) {
            $category = Category::query()->firstOrCreate(
                ['name' => $categoryName],
                [
                    'slug' => Str::slug($categoryName),
                    'status' => 'active',
                ],
            );

            foreach ($brandNames as $brandName) {
                $brand = Brand::query()->firstOrCreate(
                    ['name' => $brandName],
                    [
                        'slug' => Str::slug($brandName),
                        'status' => 'active',
                    ],
                );

                $category->brands()->syncWithoutDetaching([$brand->id]);
            }
        }
    }
}
