@extends('layouts.app')

@section('title', 'Tambah Alamat')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900">Tambah Alamat</h1>

    <div class="mt-6 max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('addresses.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="label" class="block text-sm font-semibold text-slate-700">Label (opsional)</label>
                <input id="label" type="text" name="label" value="{{ old('label') }}" placeholder="Rumah, Kantor, dll."
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="recipient_name" class="block text-sm font-semibold text-slate-700">Nama Penerima</label>
                    <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name') }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700">No. Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="province_id" class="block text-sm font-semibold text-slate-700">ID Provinsi</label>
                    <input id="province_id" type="text" name="province_id" value="{{ old('province_id') }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="province_name" class="block text-sm font-semibold text-slate-700">Nama Provinsi</label>
                    <input id="province_name" type="text" name="province_name" value="{{ old('province_name') }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="city_id" class="block text-sm font-semibold text-slate-700">ID Kota/Kabupaten</label>
                    <input id="city_id" type="text" name="city_id" value="{{ old('city_id') }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="city_name" class="block text-sm font-semibold text-slate-700">Nama Kota/Kabupaten</label>
                    <input id="city_name" type="text" name="city_name" value="{{ old('city_name') }}" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <p class="flex items-start gap-2 rounded-xl bg-brand-50 p-3 text-xs text-brand-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" /><path d="M12 16v-4M12 8h.01" />
                </svg>
                ID Provinsi dan Kota mengacu pada data RajaOngkir, digunakan untuk menghitung ongkos kirim pada tahap checkout.
            </p>

            <div>
                <label for="postal_code" class="block text-sm font-semibold text-slate-700">Kode Pos</label>
                <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="address_line" class="block text-sm font-semibold text-slate-700">Alamat Lengkap</label>
                <textarea id="address_line" name="address_line" rows="3" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">{{ old('address_line') }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="hidden" name="is_default" value="0">
                <input type="checkbox" name="is_default" value="1" class="rounded accent-brand-600" {{ old('is_default') ? 'checked' : '' }}>
                Jadikan alamat utama
            </label>

            <button type="submit" class="rounded-full bg-accent-500 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600">
                Simpan Alamat
            </button>
        </form>
    </div>
@endsection
