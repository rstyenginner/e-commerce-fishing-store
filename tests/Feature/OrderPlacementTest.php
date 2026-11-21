<?php

use App\Models\Address;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Http;

function fakeShippingCostResponse(int $cost = 9000): void
{
    Http::fake([
        '*/cost' => Http::response([
            'rajaongkir' => [
                'results' => [
                    [
                        'code' => 'jne',
                        'name' => 'JNE',
                        'costs' => [
                            [
                                'service' => 'REG',
                                'description' => 'Layanan Reguler',
                                'cost' => [['value' => $cost, 'etd' => '2-3', 'note' => '']],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);
}

test('pelanggan bisa membuat pesanan dari checkout', function () {
    fakeShippingCostResponse(9000);

    $user = User::factory()->create();
    $address = Address::factory()->create(['user_id' => $user->id]);
    $product = Product::factory()->create(['stock' => 5, 'price' => 100_000, 'weight_grams' => 500]);

    $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2]);

    $response = $this->actingAs($user)->post(route('checkout.store'), [
        'address_id' => $address->id,
        'courier' => 'jne',
        'service' => 'REG',
    ]);

    $order = $user->orders()->first();

    $response->assertRedirect(route('payment.show', $order));
    expect($order)->not->toBeNull();
    expect($order->items)->toHaveCount(1);
    expect($order->subtotal_amount)->toBe(200_000);
    expect($order->shipping_cost)->toBe(9000);
    expect($order->total_amount)->toBe(209_000);
    expect($order->shipment->courier)->toBe('jne');

    expect($product->refresh()->stock)->toBe(3);
    expect($user->cart->items()->count())->toBe(0);
});

test('pembuatan pesanan ditolak jika stok tidak cukup', function () {
    fakeShippingCostResponse(9000);

    $user = User::factory()->create();
    $address = Address::factory()->create(['user_id' => $user->id]);
    $product = Product::factory()->create(['stock' => 1]);

    $this->actingAs($user)->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 1]);

    // Stok berkurang di tempat lain setelah produk masuk keranjang.
    $product->update(['stock' => 0]);

    $response = $this->actingAs($user)->post(route('checkout.store'), [
        'address_id' => $address->id,
        'courier' => 'jne',
        'service' => 'REG',
    ]);

    $response->assertSessionHasErrors('quantity');
    expect($user->orders()->count())->toBe(0);
});
