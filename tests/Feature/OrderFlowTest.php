<?php

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest can view order form without logging in', function () {
    $availableProduct = Product::factory()->create([
        'name' => 'Kunyit Asam Test',
        'price' => 28000,
        'is_available' => true,
    ]);

    $unavailableProduct = Product::factory()->create([
        'name' => 'Jamu Habis Test',
        'price' => 30000,
        'is_available' => false,
    ]);

    $response = $this->get(route('orders.create'));

    $response->assertStatus(200)
        ->assertSee($availableProduct->name)
        ->assertDontSee($unavailableProduct->name);
});

test('guest can place order and total is always calculated from database price', function () {
    $product = Product::factory()->create([
        'name' => 'Beras Kencur Test',
        'price' => 32000,
        'is_available' => true,
    ]);

    $response = $this->post(route('orders.store'), [
        'customer_name' => 'Ibu Siti',
        'phone' => '081234567890',
        'address' => 'Jl. Merapi No. 12, Solo',
        'notes' => 'Tidak terlalu manis',
        'quantities' => [
            $product->id => 2,
        ],
        'total' => 1000, // tampered input should be ignored
        'price' => 500,  // tampered input should be ignored
    ]);

    $order = Order::first();

    expect($order)->not->toBeNull()
        ->and($order->total)->toBe(64000)
        ->and($order->status)->toBe('pending')
        ->and($order->order_code)->toStartWith('JK-')
        ->and($order->items)->toHaveCount(1)
        ->and($order->items->first()->price)->toBe(32000)
        ->and($order->items->first()->quantity)->toBe(2);

    $response->assertRedirect(route('orders.success', $order));

    $successResponse = $this->get(route('orders.success', $order));
    $successResponse->assertStatus(200)
        ->assertSee($order->order_code)
        ->assertSee('Konfirmasi via WhatsApp')
        ->assertSee('https://wa.me/', false);
});

test('order validation returns indonesian error messages', function () {
    $response = $this->post(route('orders.store'), [
        'customer_name' => '',
        'phone' => '',
        'address' => '',
        'quantities' => [],
    ]);

    $response->assertSessionHasErrors([
        'customer_name' => 'Nama lengkap wajib diisi.',
        'phone' => 'Nomor HP atau WhatsApp wajib diisi.',
        'address' => 'Alamat pengiriman wajib diisi.',
    ]);
});
