<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(protected MidtransService $midtrans)
    {
        //
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $snapToken = $order->payment?->snap_token ?? $this->midtrans->createSnapToken($order);

        return view('storefront.payment.show', [
            'order' => $order,
            'snapToken' => $snapToken,
            'clientKey' => config('services.midtrans.client_key'),
            'isProduction' => (bool) config('services.midtrans.is_production'),
        ]);
    }

    public function callback(Request $request): JsonResponse
    {
        $orderNumber = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        $expectedSignature = hash('sha512', $orderNumber.$statusCode.$grossAmount.config('services.midtrans.server_key'));

        abort_unless(hash_equals($expectedSignature, $signatureKey), 403);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        $paymentStatus = match (true) {
            in_array($transactionStatus, ['capture', 'settlement']) && $fraudStatus !== 'challenge' => PaymentStatus::Paid,
            $transactionStatus === 'pending' => PaymentStatus::Pending,
            in_array($transactionStatus, ['deny', 'failure']) => PaymentStatus::Failed,
            $transactionStatus === 'cancel' => PaymentStatus::Cancelled,
            $transactionStatus === 'expire' => PaymentStatus::Expired,
            $transactionStatus === 'refund' => PaymentStatus::Refunded,
            default => PaymentStatus::Pending,
        };

        $order->payment()->updateOrCreate([], [
            'gateway' => 'midtrans',
            'midtrans_order_id' => $orderNumber,
            'midtrans_transaction_id' => $request->input('transaction_id'),
            'payment_type' => $request->input('payment_type'),
            'status' => $paymentStatus,
            'gross_amount' => (int) $grossAmount,
            'raw_response' => $request->all(),
            'paid_at' => $paymentStatus === PaymentStatus::Paid ? now() : null,
        ]);

        if ($paymentStatus === PaymentStatus::Paid) {
            $order->update(['status' => OrderStatus::Processing, 'paid_at' => now()]);
        }

        return response()->json(['status' => 'ok']);
    }
}
