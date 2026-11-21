@extends('layouts.admin')

@section('title', 'Ubah Pengguna')

@section('content')
    <h2 class="mb-5 text-lg font-bold text-slate-800">Ubah Pengguna</h2>

    <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700">Role</label>

                @if ($user->is(auth()->user()))
                    <input type="text" value="Admin" disabled
                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-slate-500">
                    <input type="hidden" name="role" value="{{ \App\Enums\UserRole::Admin->value }}">
                    <p class="mt-1 text-xs text-slate-500">Anda tidak bisa mengubah role akun Anda sendiri.</p>
                @else
                    <select id="role" name="role" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                        @foreach (\App\Enums\UserRole::cases() as $role)
                            <option value="{{ $role->value }}" {{ old('role', $user->role->value) === $role->value ? 'selected' : '' }}>
                                {{ $role === \App\Enums\UserRole::Admin ? 'Admin' : 'Customer' }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi Baru (opsional)</label>
                <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
            </div>

            <button type="submit" class="rounded-full bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                Simpan
            </button>
        </form>
    </div>
@endsection
