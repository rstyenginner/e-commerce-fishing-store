@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-800">Daftar Produk</h2>
        <a href="{{ route('admin.products.create') }}"
            class="flex items-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
            Tambah Produk
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Stok</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($products as $product)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $product->name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $product->category->name }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ \App\Support\Rupiah::format($product->price) }}</td>
                        <td class="px-5 py-3.5">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $product->stock > 0 ? 'bg-slate-100 text-slate-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($product->is_active)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Aktif</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="font-semibold text-brand-600 hover:text-brand-800">Ubah</a>

                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 font-semibold text-rose-500 hover:text-rose-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $products->links() }}
    </div>
@endsection
