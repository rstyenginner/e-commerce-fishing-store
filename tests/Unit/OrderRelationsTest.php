<?php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;

test('order mempunyai banyak order item', function () {
    $order = Order::factory()->create();
    OrderItem::factory()->count(2)->create(['order_id' => $order->id]);

    expect($order->items)->toHaveCount(2);
});

test('order mempunyai satu shipment', function () {
    $order = Order::factory()->create();
    $shipment = Shipment::factory()->create(['order_id' => $order->id]);

    expect($order->shipment->id)->toBe($shipment->id);
});

test('order mempunyai satu payment', function () {
    $order = Order::factory()->create();
    $payment = Payment::factory()->create(['order_id' => $order->id]);

    expect($order->payment->id)->toBe($payment->id);
});
