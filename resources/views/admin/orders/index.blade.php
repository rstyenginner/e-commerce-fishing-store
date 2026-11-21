@extends('layouts.admin')

@section('title', 'Pesanan')

@php
$statusStyle = fn ($status) => match ($status->value) {
    'pending_payment' => 'bg-amber-100 text-amber-700',
    'processing' => 'bg-blue-100 text-blue-700',
    'shipped' => 'bg-indigo-100 text-indigo-700',
    'completed' => 'bg-emerald-100 text-emerald-700',
    'cancelled', 'expired' => 'bg-rose-100 text-rose-700',
    default => 'bg-slate-100 text-slate-700',
};
@endphp

@section('content')
    <h2 class="mb-5 text-lg font-bold text-slate-800">Daftar Pesanan</h2>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">No. Pesanan</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($orders as $order)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $order->order_number }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $order->user->name }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ \App\Support\Rupiah::format($order->total_amount) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyle($order->status) }}">
                                {{ $order->status->value }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-brand-600 hover:text-brand-800">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $orders->links() }}
    </div>
@endsection
