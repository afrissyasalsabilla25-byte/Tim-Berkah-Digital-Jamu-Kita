<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin register page renders split layout with role options', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200)
        ->assertSee('Portal Pengelola,')
        ->assertSee('Buat Akun Admin')
        ->assertSee('Admin Operasional')
        ->assertSee('Admin Pembukuan')
        ->assertSee('Daftar Akun Admin Baru')
        ->assertSee('Masuk di sini')
        ->assertSee('Kembali ke beranda');
});

test('admin register validates required fields, role, and password confirmation', function () {
    $response = $this->post(route('register.store'), [
        'name' => '',
        'email' => 'invalid-email',
        'role' => 'bukan_admin',
        'password' => 'short',
        'password_confirmation' => 'mismatch',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
});

test('new admin account can be registered with selected role and is redirected to admin products', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Sari Kusuma',
        'email' => 'sari.admin@jamukita.test',
        'role' => Role::ADMIN_PEMBUKUAN,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $role = Role::where('slug', Role::ADMIN_PEMBUKUAN)->first();
    expect($role)->not->toBeNull();

    $this->assertDatabaseHas('users', [
        'name' => 'Sari Kusuma',
        'email' => 'sari.admin@jamukita.test',
        'role_id' => $role->id,
    ]);

    $user = User::where('email', 'sari.admin@jamukita.test')->first();
    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('admin.products'));
});
