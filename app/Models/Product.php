<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'category', 'price', 'stock', 'unit', 'tags', 'image', 'is_available', 'description'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public const LOW_STOCK_THRESHOLD = 10;

    /**
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'Pencernaan',
        'Stamina & Pegal',
        'Imunitas',
    ];

    /**
     * @var array<int, string>
     */
    public const UNITS = [
        'btl',
        'pack',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_available' => 'boolean',
            'tags' => 'array',
        ];
    }

    /**
     * Determine whether the product stock is running low.
     */
    public function isLowStock(): bool
    {
        return $this->stock <= self::LOW_STOCK_THRESHOLD;
    }

    /**
     * Resolve the public URL for the product image.
     */
    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/kunyit-asam.jpg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/'.ltrim($this->image, '/'));
    }
}
