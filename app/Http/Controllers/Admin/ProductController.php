<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the admin product management page.
     */
    public function index(): View
    {
        if (Auth::user()?->role_id === null) {
            abort(403, 'Halaman ini hanya dapat diakses oleh admin.');
        }

        $products = [
            [
                'id' => 1,
                'name' => 'Kunyit Asam Sriwedari',
                'category' => 'Pencernaan',
                'tags' => ['Detoksifikasi', 'Perut Nyaman'],
                'price' => 28000,
                'stock' => 42,
                'unit' => 'btl',
                'low_stock' => false,
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=400&q=80',
                'description' => 'Racikan warisan kraton berbahan dasar kunyit segar pilihan dan asam jawa alami. Berkhasiat melancarkan peredaran darah, menyegarkan tubuh, meredakan nyeri perut, serta membantu proses detoksifikasi harian tanpa bahan pengawet sintetis.',
            ],
            [
                'id' => 2,
                'name' => 'Beras Kencur Pandan Wangi',
                'category' => 'Stamina & Pegal',
                'tags' => ['Stamina', 'Pegal Linu'],
                'price' => 32000,
                'stock' => 28,
                'unit' => 'btl',
                'low_stock' => false,
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=400&q=80',
                'description' => 'Kencur wangi sangrai berpadu beras pandan wangi halus, cengkeh aromatik, dan madu kaliandra pekat untuk memulihkan stamina serta meredakan pegal linu.',
            ],
            [
                'id' => 3,
                'name' => 'Temulawak Jahe Merah',
                'category' => 'Imunitas',
                'tags' => ['Imunitas Kuat', 'Hati Sehat'],
                'price' => 35000,
                'stock' => 19,
                'unit' => 'btl',
                'low_stock' => false,
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1563822249366-3efb23b8e0c9?auto=format&fit=crop&w=400&q=80',
                'description' => 'Rimpang temulawak pilihan kaya kurkuminoid yang diseduh bersama jahe merah pedas dan serai wangi keraton untuk menjaga daya tahan tubuh.',
            ],
            [
                'id' => 4,
                'name' => 'Wedang Uwuh Rempah Imogiri',
                'category' => 'Imunitas',
                'tags' => ['Penghangat', 'Antioksidan'],
                'price' => 26000,
                'stock' => 35,
                'unit' => 'pack',
                'low_stock' => false,
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?auto=format&fit=crop&w=400&q=80',
                'description' => 'Perpaduan kayu secang, cengkeh, pala, dan jahe bakar khas Imogiri yang menghangatkan badan serta kaya antioksidan alami.',
            ],
            [
                'id' => 5,
                'name' => 'Sinom Segar Daun Asam Muda',
                'category' => 'Pencernaan',
                'tags' => ['Pereda Panas', 'Pencernaan'],
                'price' => 27000,
                'stock' => 8,
                'unit' => 'btl',
                'low_stock' => true,
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=400&q=80',
                'description' => 'Daun asam muda segar dipadukan dengan kunyit kuning dan gula batu alami untuk meredakan panas dalam dan menjaga kesegaran pencernaan.',
            ],
            [
                'id' => 6,
                'name' => 'Sari Kunci Sirih Alami',
                'category' => 'Pencernaan',
                'tags' => ['Kewanitaan', 'Kesegaran Tubuh'],
                'price' => 29000,
                'stock' => 15,
                'unit' => 'btl',
                'low_stock' => false,
                'status' => 'Aktif',
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=400&q=80',
                'description' => 'Ekstrak temu kunci dan daun sirih pilihan untuk menjaga kesehatan kewanitaan dan kesegaran tubuh secara alami.',
            ],
        ];

        return view('admin.products.index', compact('products'));
    }
}
