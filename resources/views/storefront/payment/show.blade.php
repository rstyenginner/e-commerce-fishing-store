@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="mx-auto max-w-lg py-6">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
            <div class="bg-gradient-to-br from-brand-700 to-ink-950 px-8 py-10 text-center text-white">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 p-2">
                    <img src="{{ asset('img/logo-forx-mark.png') }}" alt="FOR-X" class="h-full w-full object-contain">
                </span>
                <h1 class="mt-4 text-2xl font-extrabold">Selesaikan Pembayaran</h1>
                <p class="mt-1 text-sm text-brand-100">Pesanan {{ $order->order_number }}</p>
            </div>

            <div class="px-8 py-8 text-center">
                <p class="text-sm text-slate-500">Total yang harus dibayar</p>
                <p class="mt-1 text-3xl font-extrabold text-brand-700">{{ \App\Support\Rupiah::format($order->total_amount) }}</p>

                <button id="pay-button"
                    class="mt-7 w-full rounded-full bg-accent-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600">
                    Bayar Sekarang
                </button>

                <p class="mt-5 text-xs leading-relaxed text-slate-500">
                    Anda akan diarahkan ke jendela pembayaran Midtrans (Snap). Setelah pembayaran selesai,
                    status pesanan dapat dilihat di <a href="{{ route('orders.show', $order) }}" class="font-semibold text-brand-600 hover:underline">halaman pesanan</a>.
                </p>
            </div>
        </div>
    </div>

    <script src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ $clientKey }}"></script>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function () {
                    window.location.href = '{{ route('orders.show', $order) }}';
                },
                onPending: function () {
                    window.location.href = '{{ route('orders.show', $order) }}';
                },
                onError: function () {
                    alert('Pembayaran gagal, silakan coba lagi.');
                },
                onClose: function () {
                    // Pembeli menutup jendela Snap tanpa menyelesaikan pembayaran.
                },
            });
        });
    </script>
@endsection
