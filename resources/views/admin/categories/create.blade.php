@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <h2 class="mb-5 text-lg font-bold text-slate-800">Tambah Kategori</h2>

    <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">{{ old('description') }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="rounded accent-brand-600" {{ old('is_active', true) ? 'checked' : '' }}>
                Aktif
            </label>

            <button type="submit" class="rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                Simpan
            </button>
        </form>
    </div>
@endsection
