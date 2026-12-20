<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the admin product management page.
     */
    public function index(): View
    {
        $this->authorizeAdmin();

        $products = Product::query()->orderBy('id')->get();

        $totalProducts = $products->count();
        $availableProducts = $products
            ->filter(static fn (Product $product): bool => $product->is_available && $product->stock > 0)
            ->count();
        $lowStockProducts = $products
            ->filter(static fn (Product $product): bool => $product->isLowStock())
            ->count();
        $lastUpdatedAt = $products->max('updated_at');

        return view('admin.products.index', compact(
            'products',
            'totalProducts',
            'availableProducts',
            'lowStockProducts',
            'lastUpdatedAt',
        ));
    }

    /**
     * Store a newly created product in the database.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $attributes = $request->toProductAttributes();

        if ($request->hasFile('image')) {
            $attributes['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($attributes);

        return redirect()
            ->route('admin.products')
            ->with('status', "Produk \"{$product->name}\" berhasil ditambahkan ke database.");
    }

    /**
     * Update an existing product in the database.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $attributes = $request->toProductAttributes();

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('products', 'public');
            $this->deleteStoredImage($product->image);
            $attributes['image'] = $newImagePath;
        }

        $product->update($attributes);

        return redirect()
            ->route('admin.products')
            ->with('status', "Perubahan produk \"{$product->name}\" berhasil disimpan ke database.");
    }

    /**
     * Delete a product from the database.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeAdmin();

        if ($product->orderItems()->exists()) {
            return redirect()
                ->route('admin.products')
                ->with('error', "Produk \"{$product->name}\" tidak dapat dihapus karena sudah tercatat di riwayat pesanan. "
                    .'Bila produk tidak ingin dijual lagi, nonaktifkan melalui form Ubah Produk (Status: Nonaktif).');
        }

        $name = $product->name;
        $image = $product->image;

        $product->delete();
        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.products')
            ->with('status', "Produk \"{$name}\" berhasil dihapus.");
    }

    /**
     * Ensure the authenticated user has an admin role.
     */
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role_id === null) {
            abort(403, 'Halaman ini hanya dapat diakses oleh admin.');
        }
    }

    /**
     * Delete a previously uploaded product image from the public storage disk.
     */
    private function deleteStoredImage(?string $imagePath): void
    {
        if (
            $imagePath === null
            || $imagePath === ''
            || str_starts_with($imagePath, 'http://')
            || str_starts_with($imagePath, 'https://')
            || str_starts_with($imagePath, 'images/')
        ) {
            return;
        }

        Storage::disk('public')->delete($imagePath);
    }
}
