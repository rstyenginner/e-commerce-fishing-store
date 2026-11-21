@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-brand-700">Produk</a>
        <span>/</span>
        <span class="truncate text-slate-700">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
        <div>
            @if ($product->images->isNotEmpty())
                <img src="{{ Storage::url($product->images->firstWhere('is_primary', true)?->path ?? $product->images->first()->path) }}"
                    alt="{{ $product->name }}" class="w-full rounded-2xl border border-slate-200 object-cover shadow-sm">
            @else
                <div class="flex aspect-square items-center justify-center rounded-2xl border border-slate-200 bg-gradient-to-br from-brand-50 to-slate-100 text-brand-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12c3-4 7-6 11-6 3 0 5.5 1.5 7 4-1.5 2.5-4 4-7 4-4 0-8-2-11-6Z" />
                    </svg>
                </div>
            @endif
        </div>

        <div>
            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-brand-600">
                {{ $product->category->name }}
            </span>

            <h1 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $product->name }}</h1>
            <p class="mt-3 text-3xl font-bold text-brand-700">{{ \App\Support\Rupiah::format($product->price) }}</p>

            <p class="mt-5 leading-relaxed text-slate-600">{{ $product->description }}</p>

            <div class="mt-5 flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $product->stock > 0 ? 'text-emerald-500' : 'text-rose-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                </svg>
                <span class="font-medium {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ $product->stock > 0 ? "Stok tersedia ({$product->stock})" : 'Stok habis' }}
                </span>
            </div>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.store') }}" class="mt-6 flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                        class="w-20 rounded-lg border border-slate-300 px-3 py-2.5 text-center focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    <button type="submit"
                        class="flex items-center gap-2 rounded-full bg-accent-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="20" r="1.3" /><circle cx="17" cy="20" r="1.3" /><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 8H6" />
                        </svg>
                        Tambah ke Keranjang
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
