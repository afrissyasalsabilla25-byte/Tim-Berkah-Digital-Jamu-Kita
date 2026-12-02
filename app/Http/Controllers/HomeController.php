<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the authenticated home (beranda) page.
     */
    public function index(): View
    {
        $categoryMeta = [
            'Pencernaan' => [
                'filter' => 'pencernaan',
                'label' => 'PENCERNAAN & DETOKS',
            ],
            'Stamina & Pegal' => [
                'filter' => 'stamina',
                'label' => 'PEGAL LINU & STAMINA',
            ],
            'Imunitas' => [
                'filter' => 'imunitas',
                'label' => 'FUNGSI HATI & DAYA TAHAN',
            ],
        ];

        $products = Product::query()
            ->orderBy('id')
            ->get()
            ->map(function (Product $product) use ($categoryMeta): array {
                $meta = $categoryMeta[$product->category] ?? [
                    'filter' => 'pencernaan',
                    'label' => strtoupper($product->category),
                ];

                $tags = $product->tags ?? [];
                $topBadge = $tags !== [] ? $tags[0] : $product->category;
                $attributes = $tags !== []
                    ? $tags
                    : ['100% Herbal Alami', 'Stok '.$product->stock.' '.$product->unit];

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category_filter' => $meta['filter'],
                    'category_label' => $meta['label'],
                    'top_badge' => $topBadge,
                    'rating' => '4.9',
                    'description' => $product->description ?? 'Racikan herbal alami khas Jamu Kita.',
                    'attributes' => $attributes,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'unit' => $product->unit,
                    'is_available' => $product->is_available && $product->stock > 0,
                    'image_url' => $product->imageUrl(),
                ];
            })
            ->all();

        return view('beranda', [
            'products' => $products,
        ]);
    }
}
