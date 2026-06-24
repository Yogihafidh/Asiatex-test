<!doctype html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Penjualan')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        surface: '#f8f9ff',
                        'surface-container-lowest': '#ffffff',
                        'surface-container-low': '#eff4ff',
                        'surface-container': '#e5eeff',
                        'surface-container-high': '#dce9ff',
                        'surface-container-highest': '#d3e4fe',
                        'on-surface': '#0b1c30',
                        'on-surface-variant': '#434656',
                        primary: '#003ec7',
                        'primary-container': '#0052ff',
                        'primary-fixed': '#dde1ff',
                        secondary: '#006688',
                        'secondary-container': '#00c1fd',
                        'secondary-fixed': '#c2e8ff',
                        tertiary: '#952200',
                        'tertiary-fixed': '#ffdbd2',
                        error: '#ba1a1a',
                        'error-container': '#ffdad6',
                        outline: '#737688',
                        'outline-variant': '#c3c5d9',
                    },
                    boxShadow: {
                        soft: '0 1px 3px rgba(11, 28, 48, 0.08), 0 12px 30px rgba(0, 82, 255, 0.04)',
                        fab: '0 14px 30px rgba(0, 82, 255, 0.35)',
                    },
                    maxWidth: {
                        'container-max': '1280px',
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
        }
        .empty-state-gradient {
            background: radial-gradient(circle at center, #dde1ff 0%, #f8f9ff 72%);
        }
    </style>
</head>
<body class="min-h-screen bg-surface text-on-surface antialiased pb-28 md:pb-0">
    @auth
        <header class="sticky top-0 z-40 border-b border-[#eff4ff] bg-surface/95 shadow-sm backdrop-blur">
            <div class="mx-auto flex h-16 w-full max-w-container-max items-center justify-between px-4 md:px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary-container">inventory_2</span>
                    <span class="text-base font-bold tracking-tight text-primary md:text-xl">IT Programmer Test</span>
                </a>

                <nav class="hidden items-center gap-2 md:flex">
                    <a class="{{ request()->routeIs('dashboard') ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }} rounded-full px-4 py-2 text-sm font-semibold transition-all" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('barangs.*') ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }} rounded-full px-4 py-2 text-sm font-semibold transition-all" href="{{ route('barangs.index') }}">Barang</a>
                    <a class="{{ request()->routeIs('transaksis.*') ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }} rounded-full px-4 py-2 text-sm font-semibold transition-all" href="{{ route('transaksis.index') }}">Transaksi</a>
                </nav>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-xl border border-primary-container px-4 py-2 text-sm font-semibold text-primary-container transition-all hover:bg-primary-container hover:text-white active:scale-95" type="submit">
                        Logout
                    </button>
                </form>
            </div>
        </header>
    @endauth

    <main class="mx-auto w-full max-w-container-max px-4 py-6 md:px-6 md:py-8">
        @if (session('success'))
            <div class="mb-5 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700 shadow-soft">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700 shadow-soft">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @auth
        <nav class="fixed bottom-0 left-0 z-50 flex w-full items-center justify-around rounded-t-2xl border-t border-[#eff4ff] bg-white/95 px-4 py-3 shadow-[0_-1px_16px_rgba(11,28,48,0.08)] backdrop-blur md:hidden">
            <a class="{{ request()->routeIs('dashboard') ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant' }} flex min-w-20 flex-col items-center rounded-full px-3 py-2 text-xs font-semibold transition-transform active:scale-95" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined text-[22px]">dashboard</span>
                Dashboard
            </a>
            <a class="{{ request()->routeIs('barangs.*') ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant' }} flex min-w-20 flex-col items-center rounded-full px-3 py-2 text-xs font-semibold transition-transform active:scale-95" href="{{ route('barangs.index') }}">
                <span class="material-symbols-outlined text-[22px]">inventory</span>
                Barang
            </a>
            <a class="{{ request()->routeIs('transaksis.*') ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant' }} flex min-w-20 flex-col items-center rounded-full px-3 py-2 text-xs font-semibold transition-transform active:scale-95" href="{{ route('transaksis.index') }}">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                Transaksi
            </a>
        </nav>
    @endauth

    @stack('scripts')
</body>
</html>
