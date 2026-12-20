<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function createAdminUser(): User
{
    $role = Role::firstOrCreate(
        ['slug' => Role::ADMIN_OPERASIONAL],
        ['name' => 'Admin Operasional'],
    );

    return User::factory()->create([
        'role_id' => $role->id,
    ]);
}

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

test('admin products page renders database products and edit modal', function () {
    $this->seed(ProductSeeder::class);
    Product::factory()->create(['name' => 'Sari Kunci Sirih Alami']);

    $admin = createAdminUser();

    $response = $this->actingAs($admin)->get(route('admin.products'));

    $response->assertStatus(200)
        ->assertSee('Manajemen Produk Herbal')
        ->assertSee('Tambah Produk Baru')
        ->assertSee('Kunyit Asam Sriwedari')
        ->assertSee('Sari Kunci Sirih Alami')
        ->assertSee('Ubah Produk')
        ->assertSee('Ganti Foto')
        ->assertSee('Simpan Perubahan');
});

test('non-admin customer cannot access admin products page or mutations', function () {
    $product = Product::factory()->create();
    $customer = User::factory()->create([
        'role_id' => null,
    ]);

    $this->actingAs($customer)->get(route('admin.products'))->assertStatus(403);

    $this->actingAs($customer)->post(route('admin.products.store'), [
        'name' => 'Produk Ilegal',
        'category' => 'Pencernaan',
        'price' => 20000,
        'stock' => 5,
        'unit' => 'btl',
        'is_available' => '1',
    ])->assertStatus(403);

    $this->actingAs($customer)->put(route('admin.products.update', $product), [
        'name' => 'Diubah Pembeli',
        'category' => 'Pencernaan',
        'price' => 20000,
        'stock' => 5,
        'unit' => 'btl',
        'is_available' => '1',
    ])->assertStatus(403);

    $this->actingAs($customer)->delete(route('admin.products.destroy', $product))
        ->assertStatus(403);
});

test('admin can create a new product with image and stock persisted to database', function () {
    Storage::fake('public');
    $admin = createAdminUser();
    $file = UploadedFile::fake()->image('sinom-segar.jpg', 400, 400);

    $response = $this->actingAs($admin)->post(route('admin.products.store'), [
        'name' => 'Sinom Segar Daun Asam Muda',
        'category' => 'Pencernaan',
        'price' => 27000,
        'stock' => 8,
        'unit' => 'btl',
        'is_available' => '1',
        'tags' => 'Pereda Panas, Pencernaan',
        'description' => 'Daun asam muda segar dipadukan dengan kunyit kuning.',
        'image' => $file,
    ]);

    $response->assertRedirect(route('admin.products'))
        ->assertSessionHas('status');

    $product = Product::where('name', 'Sinom Segar Daun Asam Muda')->first();

    expect($product)->not->toBeNull()
        ->and($product->category)->toBe('Pencernaan')
        ->and($product->price)->toBe(27000)
        ->and($product->stock)->toBe(8)
        ->and($product->unit)->toBe('btl')
        ->and($product->is_available)->toBeTrue()
        ->and($product->tags)->toBe(['Pereda Panas', 'Pencernaan'])
        ->and($product->image)->not->toBeNull();

    Storage::disk('public')->assertExists($product->image);
});

test('admin can update product fields stock and replace image in database', function () {
    Storage::fake('public');
    $admin = createAdminUser();

    $oldImage = UploadedFile::fake()->image('old-jamu.jpg')->store('products', 'public');
    $product = Product::factory()->create([
        'name' => 'Wedang Uwuh Lama',
        'category' => 'Imunitas',
        'price' => 25000,
        'stock' => 15,
        'unit' => 'btl',
        'is_available' => true,
        'image' => $oldImage,
    ]);

    $newImage = UploadedFile::fake()->image('new-jamu.png', 400, 400);

    $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
        'name' => 'Wedang Uwuh Rempah Imogiri',
        'category' => 'Stamina & Pegal',
        'price' => 30000,
        'stock' => 5,
        'unit' => 'pack',
        'is_available' => '0',
        'tags' => 'Penghangat, Antioksidan',
        'description' => 'Perpaduan kayu secang dan jahe bakar khas Imogiri.',
        'image' => $newImage,
    ]);

    $response->assertRedirect(route('admin.products'))
        ->assertSessionHas('status');

    $product->refresh();

    expect($product->name)->toBe('Wedang Uwuh Rempah Imogiri')
        ->and($product->category)->toBe('Stamina & Pegal')
        ->and($product->price)->toBe(30000)
        ->and($product->stock)->toBe(5)
        ->and($product->unit)->toBe('pack')
        ->and($product->is_available)->toBeFalse()
        ->and($product->tags)->toBe(['Penghangat', 'Antioksidan'])
        ->and($product->description)->toBe('Perpaduan kayu secang dan jahe bakar khas Imogiri.')
        ->and($product->image)->not->toBe($oldImage);

    Storage::disk('public')->assertMissing($oldImage);
    Storage::disk('public')->assertExists($product->image);
});

test('admin can update product stock without replacing existing image', function () {
    $admin = createAdminUser();
    $product = Product::factory()->create([
        'name' => 'Kunyit Asam Sriwedari',
        'stock' => 42,
        'image' => 'images/kunyit-asam.jpg',
    ]);

    $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
        'name' => 'Kunyit Asam Sriwedari',
        'category' => 'Pencernaan',
        'price' => 28000,
        'stock' => 60,
        'unit' => 'btl',
        'is_available' => '1',
        'tags' => 'Detoksifikasi',
        'description' => 'Racikan kunyit segar.',
    ]);

    $response->assertRedirect(route('admin.products'));

    $product->refresh();

    expect($product->stock)->toBe(60)
        ->and($product->image)->toBe('images/kunyit-asam.jpg');
});

test('admin can delete a product and its uploaded image', function () {
    Storage::fake('public');
    $admin = createAdminUser();
    $imagePath = UploadedFile::fake()->image('to-delete.jpg')->store('products', 'public');
    $product = Product::factory()->create(['image' => $imagePath]);

    $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

    $response->assertRedirect(route('admin.products'))
        ->assertSessionHas('status');

    expect(Product::find($product->id))->toBeNull();
    Storage::disk('public')->assertMissing($imagePath);
});

test('admin cannot delete a product that already appears in an order', function () {
    Storage::fake('public');
    $admin = createAdminUser();
    $imagePath = UploadedFile::fake()->image('ordered-product.jpg')->store('products', 'public');
    $product = Product::factory()->create(['image' => $imagePath]);

    $order = Order::create([
        'order_code' => 'JK-TEST-001',
        'customer_name' => 'Pelanggan Uji',
        'phone' => '081234567890',
        'address' => 'Jl. Uji No. 1, Yogyakarta',
        'total' => $product->price,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

    $response->assertRedirect(route('admin.products'))
        ->assertSessionHas('error');

    expect(Product::find($product->id))->not->toBeNull();
    Storage::disk('public')->assertExists($imagePath);
});

test('product update validates required fields and image file type', function () {
    $admin = createAdminUser();
    $product = Product::factory()->create();
    $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    $response = $this->actingAs($admin)
        ->from(route('admin.products'))
        ->put(route('admin.products.update', $product), [
            'name' => '',
            'category' => 'Tidak Valid',
            'price' => -100,
            'stock' => -5,
            'unit' => 'kg',
            'is_available' => '1',
            'image' => $invalidFile,
        ]);

    $response->assertRedirect(route('admin.products'))
        ->assertSessionHasErrors([
            'name' => 'Nama produk racikan wajib diisi.',
            'category' => 'Kategori racikan tidak valid.',
            'price' => 'Harga produk tidak boleh negatif.',
            'stock' => 'Stok produk tidak boleh negatif.',
            'unit' => 'Satuan stok tidak valid.',
            'image' => 'File yang diunggah harus berupa gambar.',
        ]);
});
