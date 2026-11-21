<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;

test('admin bisa memperbarui status pesanan dan nomor resi', function () {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->create(['status' => OrderStatus::Processing]);
    $shipment = Shipment::factory()->create(['order_id' => $order->id]);

    $response = $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
        'status' => OrderStatus::Shipped->value,
        'tracking_number' => 'JNE123456789',
    ]);

    $response->assertRedirect(route('admin.orders.show', $order));
    expect($order->refresh()->status)->toBe(OrderStatus::Shipped);
    expect($shipment->refresh()->tracking_number)->toBe('JNE123456789');
});

test('customer tidak bisa mengakses daftar pesanan admin', function () {
    $customer = User::factory()->create();

    $response = $this->actingAs($customer)->get(route('admin.orders.index'));

    $response->assertForbidden();
});
