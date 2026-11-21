<?php

use App\Models\Order;
use App\Models\User;
use App\Services\MidtransService;

test('pelanggan bisa melihat halaman pembayaran untuk pesanannya sendiri', function () {
    $this->mock(MidtransService::class, function ($mock) {
        $mock->shouldReceive('createSnapToken')->once()->andReturn('fake-snap-token');
    });

    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->get(route('payment.show', $order));

    $response->assertOk();
    $response->assertSee('fake-snap-token', false);
});

test('pelanggan tidak bisa melihat halaman pembayaran milik orang lain', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($user)->get(route('payment.show', $order));

    $response->assertForbidden();
});
