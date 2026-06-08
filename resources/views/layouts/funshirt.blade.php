<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FunShirt')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">

<header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-pink-500 font-black text-white shadow-lg shadow-pink-500/30">
                FS
            </div>

            <div>
                <p class="text-lg font-black tracking-tight">FunShirt</p>
                <p class="text-xs text-slate-400">T-shirts personalizadas</p>
            </div>
        </a>

        <nav class="hidden items-center gap-6 md:flex">
            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-300 hover:text-white">
                Início
            </a>

            <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-slate-300 hover:text-white">
                Catálogo
            </a>

            <a href="{{ route('cart.index') }}" class="text-sm font-medium text-slate-300 hover:text-white">
                Carrinho
            </a>

            @guest
                <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white">
                    Login
                </a>

                <a href="{{ route('register') }}" class="rounded-full bg-pink-500 px-5 py-2 text-sm font-bold text-white shadow-lg shadow-pink-500/30 hover:bg-pink-400">
                    Criar conta
                </a>
            @endguest

            @auth
                @php
                    $dashboardRoute = auth()->user()->user_type === 'A'
                        ? 'admin.dashboard'
                        : (auth()->user()->user_type === 'F' ? 'employee.dashboard' : 'customer.dashboard');
                @endphp

                <a href="{{ route($dashboardRoute) }}" class="rounded-full bg-pink-500 px-5 py-2 text-sm font-bold text-white shadow-lg shadow-pink-500/30 hover:bg-pink-400">
                    Área pessoal
                </a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="border-t border-white/10 bg-slate-950">
    <div class="mx-auto max-w-7xl px-6 py-8 text-center text-sm text-slate-500">
        © {{ date('Y') }} FunShirt — T-shirts personalizadas com estilo.
    </div>
</footer>

</body>
</html>