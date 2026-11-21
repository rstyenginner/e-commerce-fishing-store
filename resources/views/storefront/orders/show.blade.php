@extends('layouts.app')

@section('title', 'Pesanan '.$order->order_number)

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-slate-900">Pesanan {{ $order->order_number }}</h1>
        <span class="rounded-full bg-brand-50 px-4 py-1.5 text-sm font-semibold text-brand-700">{{ $order->status->value }}</span>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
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

            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                <div class="flex justify-between text-slate-600"><span>Subtotal</span><span class="font-medium text-slate-800">{{ \App\Support\Rupiah::format($order->subtotal_amount) }}</span></div>
                <div class="mt-1 flex justify-between text-slate-600"><span>Ongkos Kirim</span><span class="font-medium text-slate-800">{{ \App\Support\Rupiah::format($order->shipping_cost) }}</span></div>
                <div class="mt-2 flex justify-between border-t border-slate-100 pt-2 text-base font-bold text-slate-900">
                    <span>Total</span><span class="text-brand-700">{{ \App\Support\Rupiah::format($order->total_amount) }}</span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                <h3 class="mb-2 flex items-center gap-2 font-bold text-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" />
                    </svg>
                    Alamat Pengiriman
                </h3>
                <p class="font-medium text-slate-700">{{ $order->recipient_name }} &mdash; {{ $order->phone }}</p>
                <p class="mt-0.5 text-slate-500">{{ $order->address_line }}, {{ $order->city_name }}, {{ $order->province_name }} {{ $order->postal_code }}</p>
            </div>

            @if ($order->shipment)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                    <h3 class="mb-2 flex items-center gap-2 font-bold text-slate-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="7" width="15" height="13" rx="2" /><path d="M16 11h3l3 3v3a1 1 0 0 1-1 1h-5" />
                        </svg>
                        Pengiriman
                    </h3>
                    <p class="text-slate-700">{{ strtoupper($order->shipment->courier) }} - {{ $order->shipment->courier_service }} ({{ $order->shipment->service_description }})</p>
                    <p class="mt-0.5 text-slate-500">Estimasi: {{ $order->shipment->etd }} hari &middot; Status: {{ $order->shipment->status->value }}</p>
                    @if ($order->shipment->tracking_number)
                        <p class="mt-0.5 text-slate-500">No. Resi: <span class="font-medium text-slate-700">{{ $order->shipment->tracking_number }}</span></p>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-4">
            @if ($order->payment)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm shadow-sm">
                    <h3 class="mb-2 font-bold text-slate-800">Pembayaran</h3>
                    <p class="text-slate-600">Status: <span class="font-medium text-slate-800">{{ $order->payment->status->value }}</span></p>
                </div>
            @endif

            @if ($order->status === \App\Enums\OrderStatus::PendingPayment)
                <a href="{{ route('payment.show', $order) }}"
                    class="block rounded-full bg-accent-500 px-4 py-3 text-center text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600">
                    Lanjutkan Pembayaran
                </a>
            @endif
        </div>
    </div>
@endsection
