@extends('layouts.admin')

@section('title', 'Ubah Produk')

@section('content')
    <h2 class="mb-5 text-lg font-bold text-slate-800">Ubah Produk</h2>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori</label>
                    <select id="category_id" name="category_id" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama Produk</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="sku" class="block text-sm font-semibold text-slate-700">SKU</label>
                    <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
                    <textarea id="description" name="description" rows="3"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-700">Harga (Rp)</label>
                        <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-semibold text-slate-700">Stok</label>
                        <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="weight_grams" class="block text-sm font-semibold text-slate-700">Berat (gram)</label>
                        <input id="weight_grams" type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" required min="1"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="brand" class="block text-sm font-semibold text-slate-700">Merek</label>
                        <input id="brand" type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>
                </div>

                <div class="flex gap-6">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" class="rounded accent-brand-600" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                        Produk Unggulan
                    </label>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="rounded accent-brand-600" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        Aktif
                    </label>
                </div>

                <button type="submit" class="rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    Simpan
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-slate-500">Galeri Gambar</h3>

            <div class="grid grid-cols-3 gap-3">
                @foreach ($product->images as $image)
                    <div class="relative rounded-xl border border-slate-200 p-2">
                        <img src="{{ Storage::url($image->path) }}" alt="{{ $product->name }}" class="h-24 w-full rounded-lg object-cover">

                        @if ($image->is_primary)
                            <span class="absolute left-1 top-1 rounded-full bg-brand-600 px-1.5 py-0.5 text-xs font-semibold text-white">Utama</span>
                        @endif

                        <div class="mt-2 flex items-center justify-between text-xs">
                            @unless ($image->is_primary)
                                <form method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-semibold text-brand-600 hover:underline">Jadikan utama</button>
                                </form>
                            @endunless

                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-rose-500 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data"
                class="mt-5 flex items-center gap-3 rounded-xl border border-dashed border-slate-300 p-4">
                @csrf
                <input type="file" name="image" accept="image/*" required class="flex-1 text-sm">
                <button type="submit" class="shrink-0 rounded-full bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Unggah</button>
            </form>
        </div>
    </div>
@endsection
