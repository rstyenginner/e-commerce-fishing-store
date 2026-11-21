@extends('layouts.app')

@section('title', 'Alamat Saya')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-extrabold text-slate-900">Alamat Saya</h1>
        <a href="{{ route('addresses.create') }}"
            class="flex items-center gap-2 rounded-full bg-accent-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm shadow-accent-900/20 transition hover:bg-accent-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah Alamat
        </a>
    </div>

    @if ($addresses->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center text-slate-500">
            Anda belum menambahkan alamat.
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ($addresses as $address)
                <div class="rounded-2xl border bg-white p-5 shadow-sm transition {{ $address->is_default ? 'border-brand-300 ring-1 ring-brand-100' : 'border-slate-200' }}">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2 font-bold text-slate-800">
                                {{ $address->label ?? 'Alamat' }}
                                @if ($address->is_default)
                                    <span class="rounded-full bg-brand-100 px-2.5 py-0.5 text-xs font-semibold text-brand-700">Utama</span>
                                @endif
                            </div>
                            <p class="mt-1.5 text-sm font-medium text-slate-700">{{ $address->recipient_name }} &mdash; {{ $address->phone }}</p>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ $address->address_line }}, {{ $address->city_name }}, {{ $address->province_name }} {{ $address->postal_code }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center gap-4 border-t border-slate-100 pt-3 text-sm">
                        <a href="{{ route('addresses.edit', $address) }}" class="font-semibold text-brand-600 hover:text-brand-800">Ubah</a>

                        @unless ($address->is_default)
                            <form method="POST" action="{{ route('addresses.setDefault', $address) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="font-semibold text-brand-600 hover:text-brand-800">Jadikan utama</button>
                            </form>
                        @endunless

                        <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')" class="ml-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-rose-500 hover:text-rose-700">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
