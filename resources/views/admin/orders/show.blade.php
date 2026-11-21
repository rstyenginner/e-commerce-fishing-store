@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-800">Pesanan {{ $order->order_number }}</h2>
        <span class="rounded-full bg-brand-50 px-4 py-1.5 text-sm font-semibold text-brand-700">{{ $order->status->value }}</span>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Qty</th>
                            <th class="px-5 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-5 py-3.5 font-medium text-slate-800">{{ $item->product_name }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ \App\Support\Rupiah::format($item->product_price) }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $item->quantity }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-800">{{ \App\Support\Rupiah::format($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                <div class="flex justify-between text-slate-600"><span>Subtotal</span><span class="font-medium text-slate-800">{{ \App\Support\Rupiah::format($order->subtotal_amount) }}</span></div>
                <div class="mt-1 flex justify-between text-slate-600"><span>Ongkos Kirim</span><span class="font-medium text-slate-800">{{ \App\Support\Rupiah::format($order->shipping_cost) }}</span></div>
                <div class="mt-2 flex justify-between border-t border-slate-100 pt-2 text-base font-bold text-slate-900">
                    <span>Total</span><span class="text-brand-700">{{ \App\Support\Rupiah::format($order->total_amount) }}</span>
                </div>
            </div>

            <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                <h3 class="mb-2 font-bold text-slate-800">Alamat Pengiriman</h3>
                <p class="font-medium text-slate-700">{{ $order->recipient_name }} &mdash; {{ $order->phone }}</p>
                <p class="mt-0.5 text-slate-500">{{ $order->address_line }}, {{ $order->city_name }}, {{ $order->province_name }} {{ $order->postal_code }}</p>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                <h3 class="mb-2 font-bold text-slate-800">Pelanggan</h3>
                <p class="font-medium text-slate-700">{{ $order->user->name }}</p>
                <p class="text-slate-500">{{ $order->user->email }}</p>
            </div>

            @if ($order->payment)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                    <h3 class="mb-2 font-bold text-slate-800">Pembayaran</h3>
                    <p class="text-slate-600">Status: <span class="font-medium text-slate-800">{{ $order->payment->status->value }}</span></p>
                    <p class="text-slate-600">Gateway: <span class="font-medium text-slate-800">{{ $order->payment->gateway }}</span></p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700">Status Pesanan</label>
                    <select id="status" name="status" class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                        @foreach (\App\Enums\OrderStatus::cases() as $status)
                            <option value="{{ $status->value }}" {{ $order->status === $status ? 'selected' : '' }}>
                                {{ $status->value }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($order->shipment)
                    <div>
                        <label for="tracking_number" class="block text-sm font-semibold text-slate-700">No. Resi</label>
                        <input id="tracking_number" type="text" name="tracking_number" value="{{ old('tracking_number', $order->shipment->tracking_number) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>
                @endif

                <button type="submit" class="w-full rounded-full bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    Perbarui
                </button>
            </form>
        </div>
    </div>
@endsection
