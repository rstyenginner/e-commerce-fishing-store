@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-medium text-slate-500">Kategori</div>
                    <div class="mt-1 text-3xl font-extrabold text-slate-900">{{ $categoryCount }}</div>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                </span>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-medium text-slate-500">Produk</div>
                    <div class="mt-1 text-3xl font-extrabold text-slate-900">{{ $productCount }}</div>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent-50 text-accent-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4M4 7v10l8 4M4 7l8 4" />
                    </svg>
                </span>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-medium text-slate-500">Pesanan</div>
                    <div class="mt-1 text-3xl font-extrabold text-slate-900">{{ $orderCount }}</div>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 3h12l1 5H5l1-5Zm-1 5h14v12H5V8Zm4 4h6" />
                    </svg>
                </span>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <a href="{{ route('admin.products.create') }}" class="group rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center shadow-sm transition hover:border-brand-400 hover:bg-brand-50">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 text-brand-600 group-hover:bg-brand-600 group-hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
            </span>
            <p class="mt-2 text-sm font-semibold text-slate-700">Tambah Produk</p>
        </a>

        <a href="{{ route('admin.categories.create') }}" class="group rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center shadow-sm transition hover:border-brand-400 hover:bg-brand-50">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 text-brand-600 group-hover:bg-brand-600 group-hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
            </span>
            <p class="mt-2 text-sm font-semibold text-slate-700">Tambah Kategori</p>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="group rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center shadow-sm transition hover:border-brand-400 hover:bg-brand-50">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-brand-100 text-brand-600 group-hover:bg-brand-600 group-hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4M9 15l10-10m0 0h-5m5 0v5" /></svg>
            </span>
            <p class="mt-2 text-sm font-semibold text-slate-700">Kelola Pesanan</p>
        </a>
    </div>
@endsection
