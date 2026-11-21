@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto max-w-md py-6">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">
            <div class="bg-gradient-to-br from-brand-700 to-ink-950 px-8 py-8 text-center text-white">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 p-2">
                    <img src="{{ asset('img/logo-forx-mark.png') }}" alt="FOR-X" class="h-full w-full object-contain">
                </span>
                <h1 class="mt-3 text-2xl font-extrabold">Gabung dengan FOR-X</h1>
                <p class="mt-1 text-sm text-brand-100">Buat akun untuk mulai belanja perlengkapan mancing</p>
            </div>

            <div class="px-8 py-8">
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700">Nama</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                        <input id="password" type="password" name="password" required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                    </div>

                    <button type="submit"
                        class="w-full rounded-full bg-accent-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600">
                        Daftar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
