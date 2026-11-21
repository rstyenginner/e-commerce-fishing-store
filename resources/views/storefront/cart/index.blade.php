@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Belanja</h1>

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($cart->items->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-50 text-brand-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="20" r="1.3" /><circle cx="17" cy="20" r="1.3" /><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 8H6" />
                </svg>
            </div>
            <p class="mt-4 text-slate-500">Keranjang Anda masih kosong.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Jumlah</th>
                        <th class="px-5 py-3">Subtotal</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($cart->items as $item)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4 font-medium text-slate-800">{{ $item->product->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ \App\Support\Rupiah::format($item->price_snapshot) }}</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                        class="w-16 rounded-lg border border-slate-300 px-2 py-1.5 text-center focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                                    <button type="submit" class="text-xs font-semibold text-brand-600 hover:text-brand-800">Ubah</button>
                                </form>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ \App\Support\Rupiah::format($item->price_snapshot * $item->quantity) }}</td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-end gap-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-lg font-bold text-slate-800">
                Subtotal: <span class="text-brand-700">{{ \App\Support\Rupiah::format($cart->items->sum(fn ($item) => $item->price_snapshot * $item->quantity)) }}</span>
            </div>

            <a href="{{ route('checkout.show') }}"
                class="rounded-full bg-accent-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600">
                Lanjut ke Checkout
            </a>
        </div>
    @endif
@endsection
