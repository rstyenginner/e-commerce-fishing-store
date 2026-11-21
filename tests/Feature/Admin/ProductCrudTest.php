<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

test('admin bisa membuat produk baru', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($admin)->post(route('admin.products.store'), [
        'category_id' => $category->id,
        'name' => 'Joran FOR-X Carbon',
        'sku' => 'FORX-001',
        'description' => 'Joran berkualitas',
        'price' => 350000,
        'stock' => 10,
        'weight_grams' => 300,
        'brand' => 'FOR-X',
        'is_featured' => '0',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('admin.products.index'));
    $this->assertDatabaseHas('products', ['sku' => 'FORX-001', 'slug' => 'joran-for-x-carbon']);
});

test('admin bisa menghapus produk', function () {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create();

    $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

    $response->assertRedirect(route('admin.products.index'));
    $this->assertSoftDeleted('products', ['id' => $product->id]);
});

test('customer tidak bisa mengakses manajemen produk', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.products.index'));

    $response->assertForbidden();
});
