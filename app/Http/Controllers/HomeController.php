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
        $products = Product::query()->orderBy('id')->get();

        return view('beranda', [
            'products' => $products,
        ]);
    }
}
