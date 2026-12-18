<?php

use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('updating product in admin automatically updates user beranda and order form', function () {
    $role = Role::firstOrCreate(
        ['slug' => Role::ADMIN_OPERASIONAL],
        ['name' => 'Admin Operasional'],
    );

    $admin = User::factory()->create(['role_id' => $role->id]);
    $customer = User::factory()->create(['role_id' => null]);

    $product = Product::factory()->create([
        'name' => 'Jamu Awal',
        'category' => 'Imunitas',
        'price' => 25000,
        'stock' => 15,
        'unit' => 'btl',
        'is_available' => true,
    ]);

    $this->actingAs($admin)->put(route('admin.products.update', $product), [
        'name' => 'Jamu Spesial Pak Dot',
        'category' => 'Stamina & Pegal',
        'price' => 40000,
        'stock' => 20,
        'unit' => 'btl',
        'is_available' => '1',
        'tags' => 'Stamina, Segar',
        'description' => 'Racikan terbaru yang lebih mantap.',
    ])->assertRedirect(route('admin.products'));

    $this->actingAs($customer)->get(route('home'))
        ->assertStatus(200)
        ->assertSee('Jamu Spesial Pak Dot')
        ->assertSee('Rp 40.000')
        ->assertSee('Stok: 20 btl')
        ->assertDontSee('Jamu Awal');

    $this->get(route('orders.create'))
        ->assertStatus(200)
        ->assertSee('Jamu Spesial Pak Dot')
        ->assertSee('Rp 40.000')
        ->assertSee('Stok tersedia: 20 btl')
        ->assertDontSee('Jamu Awal');
});

test('setting product stock to zero in admin hides it from order form and marks habis on beranda', function () {
    $role = Role::firstOrCreate(
        ['slug' => Role::ADMIN_OPERASIONAL],
        ['name' => 'Admin Operasional'],
    );

    $admin = User::factory()->create(['role_id' => $role->id]);
    $customer = User::factory()->create(['role_id' => null]);

    $product = Product::factory()->create([
        'name' => 'Beras Kencur Uji',
        'category' => 'Stamina & Pegal',
        'price' => 30000,
        'stock' => 10,
        'unit' => 'btl',
        'is_available' => true,
    ]);

    $this->actingAs($admin)->put(route('admin.products.update', $product), [
        'name' => 'Beras Kencur Uji',
        'category' => 'Stamina & Pegal',
        'price' => 30000,
        'stock' => 0,
        'unit' => 'btl',
        'is_available' => '1',
    ])->assertRedirect(route('admin.products'));

    $this->actingAs($customer)->get(route('home'))
        ->assertStatus(200)
        ->assertSee('Beras Kencur Uji')
        ->assertSee('Habis');

    $this->get(route('orders.create'))
        ->assertStatus(200)
        ->assertDontSee('Beras Kencur Uji');
});
