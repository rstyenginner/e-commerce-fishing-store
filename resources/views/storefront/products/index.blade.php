@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="rounded-2xl bg-gradient-to-r from-brand-700 to-brand-900 px-6 py-8 text-white shadow-sm sm:px-10">
        <h1 class="text-2xl font-extrabold sm:text-3xl">Semua Produk</h1>
        <p class="mt-1 text-brand-100">Temukan perlengkapan mancing terbaik dari FOR-X.</p>
    </div>

    <div class="mt-8 flex flex-col gap-8 lg:flex-row">
        <aside class="w-full shrink-0 lg:w-56">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-slate-500">Kategori</h2>
                <nav class="flex flex-col gap-1 text-sm">
                    <a href="{{ route('products.index') }}"
                        class="rounded-lg px-3 py-2 transition {{ request('category') ? 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' : 'bg-brand-600 font-semibold text-white' }}">
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                            class="rounded-lg px-3 py-2 transition {{ request('category') === $category->slug ? 'bg-brand-600 font-semibold text-white' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>

                <form method="GET" action="{{ route('products.index') }}" class="mt-5">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7" /><path d="m21 21-4.3-4.3" />
                        </svg>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                            class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>
                </form>
            </div>
        </aside>

        <div class="flex-1">
            @if ($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center">
                    <p class="text-slate-500">Produk tidak ditemukan.</p>
                </div>
            @else
                <div class="grid grid-cols-2 gap-5 sm:grid-cols-3">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', $product) }}"
                            class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-brand-50 to-slate-100">
                                @if ($product->stock <= 0)
                                    <span class="absolute left-3 top-3 rounded-full bg-slate-800 px-2.5 py-1 text-xs font-bold text-white">Habis</span>
                                @endif
                                @php($image = $product->images->firstWhere('is_primary', true) ?? $product->images->first())
                                @if ($image)
                                    <img src="{{ Storage::url($image->path) }}" alt="{{ $product->name }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-brand-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 12c3-4 7-6 11-6 3 0 5.5 1.5 7 4-1.5 2.5-4 4-7 4-4 0-8-2-11-6Z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <div class="text-xs font-semibold uppercase tracking-wide text-brand-500">{{ $product->category->name }}</div>
                                <div class="mt-1 truncate font-semibold text-slate-800 group-hover:text-brand-700">{{ $product->name }}</div>
                                <div class="mt-1 text-base font-bold text-brand-700">{{ \App\Support\Rupiah::format($product->price) }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
