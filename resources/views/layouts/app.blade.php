<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-50 bg-gradient-to-r from-brand-700 via-brand-800 to-ink-950 shadow-md">
        <div class="flex w-full items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-10">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-xl font-extrabold tracking-tight text-white">
                <img src="{{ asset('img/logo-forx-mark.png') }}" alt="FOR-X" class="h-9 w-9 object-contain">
                <span>FOR<span class="text-accent-400">-X</span></span>
            </a>

            <nav class="flex items-center gap-1 text-sm font-medium sm:gap-2">
                <a href="{{ route('home') }}" class="rounded-full px-3 py-2 text-brand-100 transition hover:bg-white/10 hover:text-white">Beranda</a>
                <a href="{{ route('products.index') }}" class="rounded-full px-3 py-2 text-brand-100 transition hover:bg-white/10 hover:text-white">Produk</a>

                @auth
                    <a href="{{ route('orders.index') }}" class="rounded-full px-3 py-2 text-brand-100 transition hover:bg-white/10 hover:text-white">Pesanan</a>
                @endauth

                <a href="{{ route('cart.show') }}" class="relative ml-1 flex items-center gap-1.5 rounded-full px-3 py-2 text-brand-100 transition hover:bg-white/10 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.3" />
                        <circle cx="17" cy="20" r="1.3" />
                        <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 8H6" />
                    </svg>
                    <span>Keranjang</span>
                    @isset($activeCart)
                        @php($cartCount = $activeCart->items()->count())
                        @if ($cartCount > 0)
                            <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-accent-500 px-1 text-xs font-bold text-white">
                                {{ $cartCount }}
                            </span>
                        @endif
                    @endisset
                </a>

                <div class="mx-2 h-6 w-px bg-white/20"></div>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-white/10 px-4 py-2 text-white transition hover:bg-white/20">Admin</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-3 py-2 text-brand-100 transition hover:bg-white/10 hover:text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-3 py-2 text-brand-100 transition hover:bg-white/10 hover:text-white">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-accent-500 px-4 py-2 font-semibold text-white shadow-sm shadow-accent-900/30 transition hover:bg-accent-600">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="w-full px-4 py-8 sm:px-6 lg:px-10">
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

    <footer class="mt-16 bg-gradient-to-br from-ink-950 via-ink-900 to-brand-950 text-slate-300">
        <div class="w-full px-4 py-10 sm:px-6 lg:px-10">
            <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                <div>
                    <img src="{{ asset('img/logo-forx-full.png') }}" alt="FOR-X Fishing Gear" class="h-14 w-auto object-contain">
                    <p class="mt-2 max-w-sm text-sm text-slate-400">Perlengkapan mancing terbaik untuk setiap petualangan Anda di air.</p>
                </div>

                <div class="flex gap-6 text-sm text-slate-400">
                    <a href="{{ route('products.index') }}" class="hover:text-white">Produk</a>
                    <a href="{{ route('cart.show') }}" class="hover:text-white">Keranjang</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-white">Pesanan Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-white">Masuk</a>
                    @endauth
                </div>
            </div>

            <div class="mt-8 border-t border-white/10 pt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} FOR-X. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>
