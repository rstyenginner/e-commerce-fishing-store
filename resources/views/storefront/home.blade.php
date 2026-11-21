@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-800 to-ink-950 px-6 py-16 text-center shadow-xl sm:px-12 sm:py-24">
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-brand-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 h-80 w-80 rounded-full bg-accent-500/20 blur-3xl"></div>

        <img src="{{ asset('img/logo-forx-full.png') }}" alt="FOR-X Fishing Gear" class="relative mx-auto h-24 w-auto object-contain sm:h-28">

        <span class="relative mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-sm font-medium text-brand-100 backdrop-blur">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12c3-4 7-6 11-6 3 0 5.5 1.5 7 4-1.5 2.5-4 4-7 4-4 0-8-2-11-6Z" />
            </svg>
            Brand Pilihan Pemancing Indonesia
        </span>

        <h1 class="relative mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
            Selamat Datang di <span class="text-accent-400">FOR-X</span>
        </h1>
        <p class="relative mx-auto mt-4 max-w-xl text-lg text-brand-100">
            Perlengkapan mancing berkualitas untuk setiap petualangan Anda di air &mdash; dari joran, reel, hingga aksesoris lengkap.
        </p>

        <div class="relative mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('products.index') }}"
                class="rounded-full bg-accent-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-accent-900/30 transition hover:bg-accent-600 hover:shadow-accent-900/40">
                Belanja Sekarang
            </a>
            <a href="#kategori" class="rounded-full border border-white/30 px-8 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                Lihat Kategori
            </a>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section id="kategori" class="mt-14">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-900">Jelajahi Kategori</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Lihat semua &rarr;</a>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                        class="group flex flex-col items-center gap-3 rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm transition hover:-translate-y-1 hover:border-brand-300 hover:shadow-lg">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12c3-4 7-6 11-6 3 0 5.5 1.5 7 4-1.5 2.5-4 4-7 4-4 0-8-2-11-6Z" />
                            </svg>
                        </span>
                        <span class="text-sm font-semibold text-slate-700 group-hover:text-brand-700">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($featuredProducts->isNotEmpty())
        <section class="mt-14">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-900">Produk Unggulan</h2>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Lihat semua &rarr;</a>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <a href="{{ route('products.show', $product) }}"
                        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-brand-50 to-slate-100">
                            <span class="absolute left-3 top-3 rounded-full bg-accent-500 px-2.5 py-1 text-xs font-bold text-white shadow-sm">Unggulan</span>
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
                            <div class="truncate text-sm font-semibold text-slate-800 group-hover:text-brand-700">{{ $product->name }}</div>
                            <div class="mt-1 text-base font-bold text-brand-700">{{ \App\Support\Rupiah::format($product->price) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-16 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="7" width="15" height="13" rx="2" /><path d="M16 11h3l3 3v3a1 1 0 0 1-1 1h-5" /><circle cx="5.5" cy="20.5" r="1.5" /><circle cx="17.5" cy="20.5" r="1.5" />
                </svg>
            </div>
            <h3 class="mt-4 font-semibold text-slate-900">Pengiriman Terhitung Akurat</h3>
            <p class="mt-1 text-sm text-slate-500">Ongkos kirim dihitung otomatis ke seluruh Indonesia.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 4 6v6c0 5 3.5 7.5 8 9 4.5-1.5 8-4 8-9V6l-8-3Z" /><path d="m9 12 2 2 4-4" />
                </svg>
            </div>
            <h3 class="mt-4 font-semibold text-slate-900">Pembayaran Aman</h3>
            <p class="mt-1 text-sm text-slate-500">Transaksi terlindungi dengan payment gateway terpercaya.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z" />
                </svg>
            </div>
            <h3 class="mt-4 font-semibold text-slate-900">Kualitas Terpercaya</h3>
            <p class="mt-1 text-sm text-slate-500">Produk FOR-X dipilih khusus untuk para pemancing sejati.</p>
        </div>
    </section>
@endsection
