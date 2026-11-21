<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken(Order $order): string
    {
        $itemDetails = $order->items->map(fn ($item) => [
            'id' => (string) $item->product_id,
            'price' => $item->product_price,
            'quantity' => $item->quantity,
            'name' => substr($item->product_name, 0, 50),
        ])->push([
            'id' => 'SHIPPING',
            'price' => $order->shipping_cost,
            'quantity' => 1,
            'name' => 'Ongkos Kirim',
        ])->toArray();

        $snapToken = Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'phone' => $order->phone,
            ],
            'item_details' => $itemDetails,
        ]);

        $order->payment()->updateOrCreate([], [
            'gateway' => 'midtrans',
            'midtrans_order_id' => $order->order_number,
            'snap_token' => $snapToken,
            'status' => PaymentStatus::Pending,
            'gross_amount' => $order->total_amount,
        ]);

        return $snapToken;
    }
}
