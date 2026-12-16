<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view customer orders on admin orders page and sidebar highlights pesanan', function () {
    $role = Role::create([
        'name' => 'Admin Operasional',
        'slug' => Role::ADMIN_OPERASIONAL,
    ]);

    $admin = User::factory()->create([
        'role_id' => $role->id,
    ]);

    $product = Product::factory()->create([
        'name' => 'Kunyit Asam Sriwedari',
        'price' => 28000,
    ]);

    $order = Order::create([
        'order_code' => 'JK-20261216-ABCD',
        'customer_name' => 'Ibu Ratna',
        'phone' => '081234567890',
        'address' => 'Jl. Slamet Riyadi No. 10, Solo',
        'notes' => 'Gula sedikit',
        'total' => 56000,
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => 28000,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.orders'));

    $response->assertStatus(200)
        ->assertSee('Manajemen Pesanan Jamu')
        ->assertSee('JK-20261216-ABCD')
        ->assertSee('Ibu Ratna')
        ->assertSee('Kunyit Asam Sriwedari')
        ->assertSee('Menunggu')
        ->assertSee('Dikonfirmasi')
        ->assertSee('Selesai');
});

test('admin can update order status via dropdown action', function () {
    $role = Role::create([
        'name' => 'Admin Operasional',
        'slug' => Role::ADMIN_OPERASIONAL,
    ]);

    $admin = User::factory()->create([
        'role_id' => $role->id,
    ]);

    $order = Order::create([
        'order_code' => 'JK-20261216-WXYZ',
        'customer_name' => 'Pak Budi',
        'phone' => '081298765432',
        'address' => 'Jl. Merapi No. 5, Yogyakarta',
        'total' => 32000,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
        'status' => 'confirmed',
    ]);

    $response->assertRedirect(route('admin.orders'));
    expect($order->fresh()->status)->toBe('confirmed');
});

test('non-admin customer cannot access admin orders page', function () {
    $customer = User::factory()->create([
        'role_id' => null,
    ]);

    $response = $this->actingAs($customer)->get(route('admin.orders'));

    $response->assertStatus(403);
});
