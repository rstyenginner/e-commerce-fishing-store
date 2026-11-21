<?php

use App\Models\Product;
use App\Models\User;

test('tamu bisa menambahkan produk ke keranjang', function () {
    $product = Product::factory()->create(['stock' => 10]);

    $response = $this->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response->assertRedirect(route('cart.show'));
    $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 2]);
});

test('penambahan ditolak jika melebihi stok', function () {
    $product = Product::factory()->create(['stock' => 1]);

    $response = $this->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    $response->assertSessionHasErrors('quantity');
    $this->assertDatabaseMissing('cart_items', ['product_id' => $product->id]);
});

test('keranjang tamu digabung ke keranjang pengguna setelah masuk', function () {
    $product = Product::factory()->create(['stock' => 10]);

    $this->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
        ->assertRedirect(route('cart.show'));

    // Simulasikan browser yang membawa cookie sesi tamu yang sama ke request login berikutnya.
    $guestSessionId = $this->app['session']->getId();

    $user = User::factory()->create(['password' => bcrypt('password123')]);

    $this->withCookie($this->app['session']->getName(), $guestSessionId)
        ->post('/masuk', ['email' => $user->email, 'password' => 'password123'])
        ->assertRedirect(route('home'));

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $user->cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
});

test('pelanggan bisa mengubah jumlah item di keranjang', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10]);

    $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1]);
    $cartItem = $user->cart->items()->first();

    $response = $this->actingAs($user)->patch(route('cart.update', $cartItem), ['quantity' => 3]);

    $response->assertRedirect(route('cart.show'));
    expect($cartItem->refresh()->quantity)->toBe(3);
});

test('pelanggan bisa menghapus item dari keranjang', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10]);

    $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1]);
    $cartItem = $user->cart->items()->first();

    $response = $this->actingAs($user)->delete(route('cart.destroy', $cartItem));

    $response->assertRedirect(route('cart.show'));
    $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
});
