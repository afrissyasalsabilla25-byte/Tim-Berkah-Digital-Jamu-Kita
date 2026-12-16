<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_code',
    'customer_name',
    'phone',
    'address',
    'notes',
    'total',
    'status',
])]
class Order extends Model
{
    /**
     * Order status metadata for labels and badge styling.
     *
     * @var array<string, array{label: string, bg: string, color: string}>
     */
    public const STATUSES = [
        'pending' => [
            'label' => 'Menunggu',
            'bg' => '#fef3e6',
            'color' => '#b06000',
        ],
        'confirmed' => [
            'label' => 'Dikonfirmasi',
            'bg' => '#e8f0fe',
            'color' => '#1a73e8',
        ],
        'processing' => [
            'label' => 'Diproses',
            'bg' => '#fcebe4',
            'color' => '#b93818',
        ],
        'completed' => [
            'label' => 'Selesai',
            'bg' => '#e6f4ea',
            'color' => '#2e7d32',
        ],
        'cancelled' => [
            'label' => 'Dibatalkan',
            'bg' => '#f3e8ea',
            'color' => '#9f1239',
        ],
    ];

    /**
     * Use order_code for public route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total' => 'integer',
        ];
    }
}
