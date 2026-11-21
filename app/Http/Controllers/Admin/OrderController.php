<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('user')->orderByDesc('created_at')->paginate(15);

        return view('admin.orders.index', ['orders' => $orders]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items', 'shipment', 'payment', 'user']),
        ]);
    }

    public function update(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $data = $request->validated();

        $order->update(['status' => $data['status']]);

        if ($order->shipment && isset($data['tracking_number'])) {
            $order->shipment->update(['tracking_number' => $data['tracking_number']]);
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Status pesanan berhasil diperbarui.');
    }
}
