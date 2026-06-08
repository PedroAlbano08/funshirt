@extends('layouts.funshirt')

@section('title', 'Carrinho - FunShirt')

@section('content')

<section class="border-b border-white/10 bg-slate-900">
    <div class="mx-auto max-w-7xl px-6 py-14">
        <p class="mb-3 text-sm font-bold uppercase tracking-widest text-pink-400">
            Carrinho
        </p>

        <h1 class="text-4xl font-black tracking-tight md:text-5xl">
            A tua encomenda
        </h1>

        <p class="mt-4 max-w-2xl text-slate-400">
            Confirma as t-shirts escolhidas antes de avançar para o checkout.
        </p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-12">

    @if(session('success'))
        <div class="mb-8 rounded-3xl border border-green-500/30 bg-green-500/10 p-5 text-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))

        <div class="rounded-[2rem] border border-white/10 bg-white/5 p-12 text-center shadow-2xl">
            <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-pink-500/20 text-4xl">
                🛒
            </div>

            <h2 class="text-3xl font-black">
                O carrinho está vazio
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-slate-400">
                Ainda não adicionaste nenhuma t-shirt. Vai ao catálogo, escolhe um design e começa a personalizar.
            </p>

            <a href="{{ route('catalog.index') }}"
               class="mt-8 inline-flex rounded-full bg-pink-500 px-8 py-4 font-bold text-white shadow-xl shadow-pink-500/30 hover:bg-pink-400">
                Ver catálogo
            </a>
        </div>

    @else

        @php
            $total = collect($cart)->sum('sub_total');
            $totalItems = collect($cart)->sum('qty');
        @endphp

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            <div class="space-y-5 lg:col-span-2">

                @foreach($cart as $key => $item)
                    <article class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-xl">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-[140px_1fr]">

                            <div class="flex h-36 items-center justify-center rounded-3xl bg-slate-900 p-4">
                                @if($item['image_url'])
                                    <img
                                        src="{{ asset('storage/tshirt_images/' . $item['image_url']) }}"
                                        alt="{{ $item['image_name'] }}"
                                        class="max-h-full object-contain"
                                    >
                                @else
                                    <span class="text-sm text-slate-500">Sem imagem</span>
                                @endif
                            </div>

                            <div>
                                <div class="flex flex-col justify-between gap-4 md:flex-row">
                                    <div>
                                        <h2 class="text-2xl font-black">
                                            {{ $item['image_name'] }}
                                        </h2>

                                        <div class="mt-3 flex flex-wrap gap-2 text-sm">
                                            <span class="rounded-full bg-slate-900 px-3 py-1 text-slate-300">
                                                Cor: {{ $item['color_name'] }}
                                            </span>

                                            <span class="rounded-full bg-slate-900 px-3 py-1 text-slate-300">
                                                Tamanho: {{ $item['size'] }}
                                            </span>

                                            <span class="rounded-full bg-slate-900 px-3 py-1 text-slate-300">
                                                Qtd: {{ $item['qty'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="text-left md:text-right">
                                        <p class="text-sm text-slate-400">Subtotal</p>
                                        <p class="text-2xl font-black text-white">
                                            {{ number_format($item['sub_total'], 2, ',', '.') }} €
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-6 flex flex-col justify-between gap-4 border-t border-white/10 pt-5 md:flex-row md:items-center">
                                    <div>
                                        <p class="text-sm text-slate-400">
                                            Preço unitário:
                                            <span class="font-bold text-slate-200">
                                                {{ number_format($item['unit_price'], 2, ',', '.') }} €
                                            </span>
                                        </p>
                                    </div>

                                    <div class="flex flex-col gap-3 sm:flex-row">
                                        <form method="POST" action="{{ route('cart.update', $key) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="number"
                                                name="qty"
                                                min="0"
                                                value="{{ $item['qty'] }}"
                                                class="w-24 rounded-2xl border border-white/10 bg-slate-900 px-4 py-2 text-white focus:border-pink-400 focus:ring-pink-400"
                                            >

                                            <button
                                                type="submit"
                                                class="rounded-2xl bg-white/10 px-4 py-2 font-bold text-white hover:bg-white/20"
                                            >
                                                Atualizar
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('cart.remove', $key) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-2xl border border-red-500/30 bg-red-500/10 px-4 py-2 font-bold text-red-200 hover:bg-red-500/20"
                                            >
                                                Remover
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </article>
                @endforeach

            </div>

            <aside class="h-fit rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl lg:sticky lg:top-28">
                <h2 class="text-2xl font-black">
                    Resumo
                </h2>

                <div class="mt-6 space-y-4 border-b border-white/10 pb-6">
                    <div class="flex justify-between text-slate-300">
                        <span>Total de itens</span>
                        <span class="font-bold text-white">{{ $totalItems }}</span>
                    </div>

                    <div class="flex justify-between text-slate-300">
                        <span>Linhas no carrinho</span>
                        <span class="font-bold text-white">{{ count($cart) }}</span>
                    </div>
                </div>

                <div class="mt-6 flex justify-between">
                    <span class="text-lg font-bold text-slate-300">Total</span>
                    <span class="text-3xl font-black text-white">
                        {{ number_format($total, 2, ',', '.') }} €
                    </span>
                </div>

                <div class="mt-8 space-y-3">
                    @auth
                        @if(auth()->user()->user_type === 'C')
                            <a href="{{ route('checkout.create') }}"
                               class="block rounded-2xl bg-pink-500 px-6 py-4 text-center font-black text-white shadow-xl shadow-pink-500/30 hover:bg-pink-400">
                                Avançar para checkout
                            </a>
                        @else
                            <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-200">
                                Apenas clientes podem finalizar encomendas.
                            </div>
                        @endif
                    @endauth

                    @guest
                        <a href="{{ route('login') }}"
                           class="block rounded-2xl bg-pink-500 px-6 py-4 text-center font-black text-white shadow-xl shadow-pink-500/30 hover:bg-pink-400">
                            Fazer login para finalizar
                        </a>
                    @endguest

                    <a href="{{ route('catalog.index') }}"
                       class="block rounded-2xl border border-white/10 px-6 py-4 text-center font-bold text-white hover:bg-white/10">
                        Continuar a comprar
                    </a>

                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-2xl border border-red-500/30 bg-red-500/10 px-6 py-4 font-bold text-red-200 hover:bg-red-500/20"
                        >
                            Limpar carrinho
                        </button>
                    </form>
                </div>
            </aside>

        </div>

    @endif

</section>

@endsection