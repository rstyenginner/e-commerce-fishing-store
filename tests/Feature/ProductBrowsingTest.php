<?php

use App\Models\Category;
use App\Models\Product;

test('pelanggan bisa melihat daftar produk', function () {
    $product = Product::factory()->create(['is_active' => true]);

    $response = $this->get(route('products.index'));

    $response->assertOk();
    $response->assertSee($product->name);
});

test('pelanggan bisa memfilter produk berdasarkan kategori', function () {
    $category = Category::factory()->create();
    $matching = Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);
    $other = Product::factory()->create(['is_active' => true]);

    $response = $this->get(route('products.index', ['category' => $category->slug]));

    $response->assertSee($matching->name);
    $response->assertDontSee($other->name);
});

test('pelanggan bisa melihat detail produk', function () {
    $product = Product::factory()->create(['is_active' => true]);

    $response = $this->get(route('products.show', $product));

    $response->assertOk();
    $response->assertSee($product->name);
});

test('produk nonaktif tidak bisa diakses', function () {
    $product = Product::factory()->create(['is_active' => false]);

    $response = $this->get(route('products.show', $product));

    $response->assertNotFound();
});
