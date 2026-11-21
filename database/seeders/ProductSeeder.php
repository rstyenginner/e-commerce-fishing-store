<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category' => 'Aksesoris Mancing',
                'name' => 'Tas Joran FOR-X',
                'price' => 185_000,
                'weight_grams' => 900,
                'description' => 'Tas joran FOR-X tersedia dalam 3 ukuran (80cm, 100cm, 120cm) dan berbagai pilihan warna: navy, merah, coklat, maroon, kuning, dan hitam. Dilengkapi kompartemen depan untuk aksesoris tambahan.',
                'images' => [
                    'tas-joran-navy-1.png',
                    'tas-joran-navy-2.jpg',
                    'tas-joran-merah.jpg',
                    'tas-joran-coklat.jpg',
                    'tas-joran-maroon.jpg',
                    'tas-joran-kuning.jpg',
                    'tas-joran-hitam.jpg',
                    'tas-joran-ukuran.jpg',
                ],
            ],
            [
                'category' => 'Aksesoris Mancing',
                'name' => 'Tas Reel FOR-X',
                'price' => 95_000,
                'weight_grams' => 300,
                'description' => 'Tas/pouch reel FOR-X berbahan tebal dengan resleting, ukuran 22x17x10cm. Cocok untuk menyimpan reel pancing agar tetap rapi dan terlindungi.',
                'images' => [
                    'tas-reel-1.jpg',
                    'tas-reel-2.jpg',
                ],
            ],
            [
                'category' => 'Apparel',
                'name' => 'Kaos FOR-X Long Sleeve',
                'price' => 150_000,
                'weight_grams' => 250,
                'description' => 'Kaos lengan panjang FOR-X dengan sablon desain di dada depan dan logo FOR-X di bagian punggung. Nyaman dipakai untuk aktivitas memancing maupun sehari-hari.',
                'images' => [
                    'kaos-forx.jpg',
                ],
            ],
        ];

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->first();

            if (! $category) {
                continue;
            }

            $product = Product::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'sku' => 'FORX-'.strtoupper(Str::random(6)),
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'stock' => 50,
                    'weight_grams' => $data['weight_grams'],
                    'brand' => 'FOR-X',
                    'is_featured' => true,
                    'is_active' => true,
                ],
            );

            if ($product->images()->exists()) {
                continue;
            }

            foreach ($data['images'] as $index => $filename) {
                $product->images()->create([
                    'path' => 'products/'.$filename,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
