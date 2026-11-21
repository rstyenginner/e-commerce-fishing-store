@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <h2 class="mb-5 text-lg font-bold text-slate-800">Tambah Produk</h2>

    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori</label>
                <select id="category_id" name="category_id" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="sku" class="block text-sm font-semibold text-slate-700">SKU</label>
                <input id="sku" type="text" name="sku" value="{{ old('sku') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-semibold text-slate-700">Harga (Rp)</label>
                    <input id="price" type="number" name="price" value="{{ old('price') }}" required min="0"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="stock" class="block text-sm font-semibold text-slate-700">Stok</label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', 0) }}" required min="0"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="weight_grams" class="block text-sm font-semibold text-slate-700">Berat (gram)</label>
                    <input id="weight_grams" type="number" name="weight_grams" value="{{ old('weight_grams') }}" required min="1"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="brand" class="block text-sm font-semibold text-slate-700">Merek</label>
                    <input id="brand" type="text" name="brand" value="{{ old('brand', 'FOR-X') }}"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div class="flex gap-6">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" class="rounded accent-brand-600" {{ old('is_featured') ? 'checked' : '' }}>
                    Produk Unggulan
                </label>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="rounded accent-brand-600" {{ old('is_active', true) ? 'checked' : '' }}>
                    Aktif
                </label>
            </div>

            <button type="submit" class="rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                Simpan
            </button>
        </form>

        <p class="mt-4 flex items-start gap-2 rounded-xl bg-brand-50 p-3 text-xs text-brand-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" /><path d="M12 16v-4M12 8h.01" />
            </svg>
            Unggah gambar produk dapat dilakukan setelah produk disimpan.
        </p>
    </div>
@endsection
