<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;

function midtransPayload(Order $order, string $transactionStatus, string $fraudStatus = 'accept'): array
{
    $statusCode = '200';
    $grossAmount = number_format($order->total_amount, 2, '.', '');
    $serverKey = config('services.midtrans.server_key');

    return [
        'order_id' => $order->order_number,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => hash('sha512', $order->order_number.$statusCode.$grossAmount.$serverKey),
        'transaction_status' => $transactionStatus,
        'fraud_status' => $fraudStatus,
        'transaction_id' => 'midtrans-txn-123',
        'payment_type' => 'qris',
    ];
}

test('callback dengan signature valid dan status settlement menandai pesanan sudah dibayar', function () {
    $order = Order::factory()->create(['status' => OrderStatus::PendingPayment]);

    $response = $this->postJson(route('midtrans.callback'), midtransPayload($order, 'settlement'));

    $response->assertOk();
    expect($order->refresh()->status)->toBe(OrderStatus::Processing);
    expect($order->payment->status)->toBe(PaymentStatus::Paid);
});

test('callback bersifat idempoten saat dikirim ulang', function () {
    $order = Order::factory()->create(['status' => OrderStatus::PendingPayment]);
    $payload = midtransPayload($order, 'settlement');

    $this->postJson(route('midtrans.callback'), $payload)->assertOk();
    $this->postJson(route('midtrans.callback'), $payload)->assertOk();

    expect(Payment::where('order_id', $order->id)->count())->toBe(1);
    expect($order->refresh()->status)->toBe(OrderStatus::Processing);
});

test('callback dengan signature tidak valid ditolak', function () {
    $order = Order::factory()->create(['status' => OrderStatus::PendingPayment]);
    $payload = midtransPayload($order, 'settlement');
    $payload['signature_key'] = 'signature-palsu';

    $response = $this->postJson(route('midtrans.callback'), $payload);

    $response->assertForbidden();
    expect($order->refresh()->status)->toBe(OrderStatus::PendingPayment);
});

test('callback dengan status pending tidak mengubah status pesanan', function () {
    $order = Order::factory()->create(['status' => OrderStatus::PendingPayment]);

    $this->postJson(route('midtrans.callback'), midtransPayload($order, 'pending'))->assertOk();

    expect($order->refresh()->status)->toBe(OrderStatus::PendingPayment);
    expect($order->payment->status)->toBe(PaymentStatus::Pending);
});
