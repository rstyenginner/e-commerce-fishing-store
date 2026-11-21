<?php

use App\Models\Address;
use App\Models\Product;
use App\Models\User;

test('tamu diarahkan ke halaman masuk saat mengakses checkout', function () {
    $response = $this->get(route('checkout.show'));

    $response->assertRedirect(route('login'));
});

test('checkout mengarahkan ke keranjang jika keranjang kosong', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('checkout.show'));

    $response->assertRedirect(route('cart.show'));
});

test('pelanggan bisa melihat halaman checkout dengan isi keranjang', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10]);
    Address::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1]);

    $response = $this->actingAs($user)->get(route('checkout.show'));

    $response->assertOk();
    $response->assertSee($product->name);
});
