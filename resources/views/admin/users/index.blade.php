@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-800">Daftar Pengguna</h2>
        <a href="{{ route('admin.users.create') }}"
            class="flex items-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14" /></svg>
            Tambah Pengguna
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Bergabung</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $user)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-medium text-slate-800">
                            {{ $user->name }}
                            @if ($user->is(auth()->user()))
                                <span class="ml-1 rounded-full bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-600">Anda</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $user->email }}</td>
                        <td class="px-5 py-3.5">
                            @if ($user->role === \App\Enums\UserRole::Admin)
                                <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700">Admin</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Customer</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-brand-600 hover:text-brand-800">Ubah</a>

                            @unless ($user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-3 font-semibold text-rose-500 hover:text-rose-700">Hapus</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $users->links() }}
    </div>
@endsection
