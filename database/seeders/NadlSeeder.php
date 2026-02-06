<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class NadlSeeder extends Seeder
{
    public function run(): void
    {
        $cat1 = Category::firstOrCreate(
            ['slug' => 'streetwear'],
            ['name' => 'Streetwear']
        );

        $cat2 = Category::firstOrCreate(
            ['slug' => 'y2k'],
            ['name' => 'Y2K']
        );

        $products = [
            [
                'category_id' => $cat1->id,
                'name' => 'NADL Cropped Hoodie Mahogany',
                'price' => 289000,
                'compare_at_price' => 349000,
                'stock' => 25,
                'is_active' => true,
                'description' => 'Premium fabric, cut modern, nyaman dipakai harian.',
            ],
            [
                'category_id' => $cat2->id,
                'name' => 'NADL Y2K Baby Tee Beige',
                'price' => 179000,
                'compare_at_price' => 219000,
                'stock' => 40,
                'is_active' => true,
                'description' => 'Fit y2k clean, bahan adem, cocok daily outfit.',
            ],
            [
                'category_id' => $cat1->id,
                'name' => 'NADL Cargo Skirt Sand',
                'price' => 249000,
                'compare_at_price' => null,
                'stock' => 18,
                'is_active' => true,
                'description' => 'Cargo skirt premium dengan tone beige-sand.',
            ],
            [
                'category_id' => $cat2->id,
                'name' => 'NADL Wide Pants Cocoa',
                'price' => 269000,
                'compare_at_price' => 319000,
                'stock' => 22,
                'is_active' => true,
                'description' => 'Wide pants warna cocoa, look clean & premium.',
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                array_merge($p, ['slug' => Str::slug($p['name'])])
            );
        }
    }
}
