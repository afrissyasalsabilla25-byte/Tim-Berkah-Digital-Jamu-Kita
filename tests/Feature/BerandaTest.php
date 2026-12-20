<?php

use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('visitors can access beranda directly without logging in and see admin login button', function () {
    $this->seed(ProductSeeder::class);

    $this->get(route('home'))
        ->assertStatus(200)
        ->assertSee('Beranda')
        ->assertSee('Login Admin')
        ->assertSee(route('login'))
        ->assertSee('Warisan Racikan 1928')
        ->assertSee('Menghidupkan Tradisi Rempah')
        ->assertSee('Katalog Racikan Produk Pilihan')
        ->assertSee('Kunyit Asam Sriwedari')
        ->assertSee('Beras Kencur Pandan Wangi')
        ->assertSee('Temulawak Jahe Merah')
        ->assertSee('Rp 28.000');

    $this->get(route('beranda'))
        ->assertStatus(200)
        ->assertSee('Katalog Racikan Produk Pilihan');
});

test('beranda reflects updated product price and out of stock state from database', function () {
    Product::factory()->create([
        'name' => 'Sinom Segar Spesial',
        'price' => 33000,
        'stock' => 0,
        'is_available' => true,
        'image' => 'products/sinom.jpg',
    ]);

    $response = $this->get(route('home'));

    $response->assertStatus(200)
        ->assertSee('Sinom Segar Spesial')
        ->assertSee('Rp 33.000')
        ->assertSee('Habis')
        ->assertSee('storage/products/sinom.jpg');
});

test('authenticated admin sees admin panel link and logout button on beranda navbar', function () {
    $role = Role::create([
        'name' => 'Admin Operasional',
        'slug' => Role::ADMIN_OPERASIONAL,
    ]);

    $admin = User::factory()->create([
        'name' => 'Admin Jamu',
        'role_id' => $role->id,
    ]);

    $response = $this->actingAs($admin)->get(route('home'));

    $response->assertStatus(200)
        ->assertSee('Admin Jamu')
        ->assertSee('Panel Admin')
        ->assertSee('Keluar')
        ->assertDontSee('Login Admin');
});
