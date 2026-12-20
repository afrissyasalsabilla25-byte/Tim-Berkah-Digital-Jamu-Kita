<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin login page renders split layout with link to add admin account and beranda', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200)
        ->assertSee('Jamu')
        ->assertSee('Portal Admin')
        ->assertSee('Login Admin')
        ->assertSee('Masuk ke Panel Admin')
        ->assertSee('Tambah Akun Admin Baru')
        ->assertSee(route('register'))
        ->assertSee(route('home'));
});

test('admin login validates required fields', function () {
    $response = $this->post(route('login.authenticate'), []);

    $response->assertSessionHasErrors(['email', 'password']);
});

test('admin user can login and is redirected to admin products page', function () {
    $role = Role::create([
        'name' => 'Admin Operasional',
        'slug' => Role::ADMIN_OPERASIONAL,
    ]);

    $admin = User::factory()->create([
        'email' => 'admin@jamukita.test',
        'password' => bcrypt('secret123'),
        'role_id' => $role->id,
    ]);

    $response = $this->post(route('login.authenticate'), [
        'email' => $admin->email,
        'password' => 'secret123',
    ]);

    $this->assertAuthenticatedAs($admin);
    $response->assertRedirect(route('admin.products'));
});

test('non-admin account is rejected at admin login', function () {
    $customer = User::factory()->create([
        'password' => bcrypt('secret123'),
        'role_id' => null,
    ]);

    $response = $this->from(route('login'))->post(route('login.authenticate'), [
        'email' => $customer->email,
        'password' => 'secret123',
    ]);

    $this->assertGuest();
    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email']);
});
