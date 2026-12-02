<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin user is redirected to admin products page on login', function () {
    $role = Role::create([
        'name' => 'Admin Operasional',
        'slug' => Role::ADMIN_OPERASIONAL,
    ]);

    $admin = User::factory()->create([
        'email' => 'operasional@jamukita.test',
        'password' => bcrypt('password'),
        'role_id' => $role->id,
    ]);

    $response = $this->post(route('login.authenticate'), [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($admin);
    $response->assertRedirect(route('admin.products'));
});

test('admin products page renders product cards and edit modal', function () {
    $role = Role::create([
        'name' => 'Admin Operasional',
        'slug' => Role::ADMIN_OPERASIONAL,
    ]);

    $admin = User::factory()->create([
        'role_id' => $role->id,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.products'));

    $response->assertStatus(200)
        ->assertSee('Manajemen Produk Herbal')
        ->assertSee('Tambah Produk Baru')
        ->assertSee('Kunyit Asam Sriwedari')
        ->assertSee('Sari Kunci Sirih Alami')
        ->assertSee('Ubah Produk')
        ->assertSee('Simpan Perubahan');
});

test('non-admin customer cannot access admin products page', function () {
    $customer = User::factory()->create([
        'role_id' => null,
    ]);

    $response = $this->actingAs($customer)->get(route('admin.products'));

    $response->assertStatus(403);
});
