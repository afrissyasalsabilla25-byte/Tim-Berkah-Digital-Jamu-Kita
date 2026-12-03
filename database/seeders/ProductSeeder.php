<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kunyit Asam Sriwedari',
                'category' => 'Pencernaan',
                'price' => 28000,
                'stock' => 42,
                'unit' => 'btl',
                'tags' => ['Detoksifikasi', 'Perut Nyaman'],
                'image' => 'images/kunyit-asam.jpg',
                'is_available' => true,
                'description' => 'Kunyit biang segar berpadu asam Jawa matang dan gula aren kelapa organik. Menyegarkan tubuh seketika, meluruhkan racun, dan melancarkan sirkulasi peredaran darah.',
            ],
            [
                'name' => 'Beras Kencur Pandan Wangi',
                'category' => 'Stamina & Pegal',
                'price' => 32000,
                'stock' => 28,
                'unit' => 'btl',
                'tags' => ['Stamina', 'Pegal Linu'],
                'image' => 'images/beras-kencur.jpg',
                'is_available' => true,
                'description' => 'Kencur wangi sangrai, beras sangrai pandan wangi halus, cengkeh aromatik, dan madu kaliandra pekat. Menghangatkan badan, mengusir lelah, dan mengembalikan stamina.',
            ],
            [
                'name' => 'Temulawak Jahe Merah',
                'category' => 'Imunitas',
                'price' => 35000,
                'stock' => 19,
                'unit' => 'btl',
                'tags' => ['Imunitas Kuat', 'Hati Sehat'],
                'image' => 'images/temulawak-jahe.jpg',
                'is_available' => true,
                'description' => 'Rimpang temulawak kaya kurkuminoid tinggi berpadu gigitan jahe merah pedas dan serai wangi keraton. Menstimulasi sistem imun, merawat fungsi liver, dan menangkal flu.',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
