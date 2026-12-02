<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class ProductFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role_id !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', $this->nameUniqueRule()],
            'category' => ['required', 'string', Rule::in(Product::CATEGORIES)],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', Rule::in(Product::UNITS)],
            'is_available' => ['required', 'boolean'],
            'tags' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk racikan wajib diisi.',
            'name.unique' => 'Nama produk sudah digunakan oleh produk lain.',
            'category.required' => 'Kategori racikan wajib dipilih.',
            'category.in' => 'Kategori racikan tidak valid.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga produk harus berupa angka bulat.',
            'price.min' => 'Harga produk tidak boleh negatif.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok produk harus berupa angka bulat.',
            'stock.min' => 'Stok produk tidak boleh negatif.',
            'unit.required' => 'Satuan stok wajib dipilih.',
            'unit.in' => 'Satuan stok tidak valid.',
            'is_available.required' => 'Status ketersediaan produk wajib dipilih.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /**
     * Build sanitized attributes ready for Product persistence.
     *
     * @return array<string, mixed>
     */
    public function toProductAttributes(): array
    {
        $validated = $this->validated();

        $tags = collect(explode(',', (string) ($validated['tags'] ?? '')))
            ->map(static fn (string $tag): string => trim($tag))
            ->filter(static fn (string $tag): bool => $tag !== '')
            ->unique()
            ->take(5)
            ->values()
            ->all();

        return [
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => (int) $validated['price'],
            'stock' => (int) $validated['stock'],
            'unit' => $validated['unit'],
            'is_available' => (bool) $validated['is_available'],
            'tags' => $tags,
            'description' => $validated['description'] ?? null,
        ];
    }

    /**
     * Unique validation rule for the product name.
     */
    abstract protected function nameUniqueRule(): mixed;
}
