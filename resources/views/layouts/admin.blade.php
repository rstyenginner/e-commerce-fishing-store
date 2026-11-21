<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <div class="flex min-h-screen w-full">
        <aside class="flex w-64 shrink-0 flex-col bg-gradient-to-b from-ink-950 via-ink-900 to-ink-800 text-slate-300">
            <div class="flex items-center gap-2.5 px-6 py-5 text-lg font-extrabold text-white">
                <img src="{{ asset('img/logo-forx-mark.png') }}" alt="FOR-X" class="h-9 w-9 object-contain">
                <span>FOR<span class="text-rose-500">-X</span> <span class="font-normal text-slate-400">Admin</span></span>
            </div>

            <nav class="mt-4 flex flex-1 flex-col gap-1 px-3 text-sm">
                @php($navItem = fn (string $route, string $label, string $icon) => [$route, $label, $icon])
                @foreach ([
                    $navItem('admin.dashboard', 'Dashboard', 'M3 12 12 4l9 8M5 10v10h14V10'),
                    $navItem('admin.categories.index', 'Kategori', 'M4 6h16M4 12h16M4 18h7'),
                    $navItem('admin.products.index', 'Produk', 'M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4M4 7v10l8 4M4 7l8 4'),
                    $navItem('admin.orders.index', 'Pesanan', 'M6 3h12l1 5H5l1-5Zm-1 5h14v12H5V8Zm4 4h6'),
                    $navItem('admin.users.index', 'Pengguna', 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1'),
                ] as [$routeName, $label, $icon])
                    <a href="{{ route($routeName) }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs($routeName.'*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="mb-3 flex items-center gap-3 rounded-lg bg-white/5 px-3 py-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <a href="{{ route('home') }}" class="mb-1 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-400 transition hover:bg-white/5 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Lihat Toko
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-rose-300 transition hover:bg-rose-500/10 hover:text-rose-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-8 py-4 shadow-sm">
                <h1 class="text-xl font-bold text-slate-900">@yield('title', 'Panel Admin')</h1>
            </header>

            <main class="px-8 py-6">
                @if (session('status'))
                    <div class="mb-6 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
