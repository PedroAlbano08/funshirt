@extends('layouts.funshirt')

@section('title', 'FunShirt - T-shirts Personalizadas')

@section('content')

<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-pink-600/30 via-purple-700/20 to-cyan-500/20"></div>
    <div class="absolute -top-32 right-0 h-96 w-96 rounded-full bg-pink-500/20 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 h-96 w-96 rounded-full bg-cyan-500/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-24 md:grid-cols-2">

        <div>
            <span class="mb-5 inline-flex rounded-full border border-pink-400/30 bg-pink-500/10 px-4 py-2 text-sm font-semibold text-pink-200">
                Loja online de t-shirts estampadas
            </span>

            <h1 class="max-w-3xl text-5xl font-black leading-tight tracking-tight md:text-7xl">
                Cria uma t-shirt
                <span class="bg-gradient-to-r from-pink-400 to-cyan-300 bg-clip-text text-transparent">
                    única.
                </span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                Escolhe um design do catálogo ou envia a tua própria imagem.
                Depois escolhes a cor, o tamanho e a quantidade.
            </p>

            <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                <a href="{{ route('catalog.index') }}"
                   class="rounded-full bg-pink-500 px-8 py-4 text-center font-bold text-white shadow-xl shadow-pink-500/30 hover:bg-pink-400">
                    Ver catálogo
                </a>

                <a href="{{ route('cart.index') }}"
                   class="rounded-full border border-white/15 px-8 py-4 text-center font-bold text-white hover:bg-white/10">
                    Ver carrinho
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-2xl backdrop-blur">
                <div class="rounded-[1.5rem] bg-slate-900 p-8">
                    <div class="mx-auto flex h-80 w-64 items-center justify-center rounded-3xl bg-white text-slate-950 shadow-xl">
                        <div class="text-center">
                            <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-pink-500 text-4xl font-black text-white">
                                FS
                            </div>
                            <p class="text-xl font-black">Your Design</p>
                            <p class="mt-2 text-sm text-slate-500">printed here</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute -bottom-6 -left-6 rounded-2xl border border-white/10 bg-white/10 px-5 py-4 backdrop-blur">
                <p class="text-sm text-slate-300">Preço desde</p>
                <p class="text-2xl font-black text-white">15,00 €</p>
            </div>
        </div>

    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-20">
    <div class="mb-12 text-center">
        <h2 class="text-3xl font-black md:text-4xl">
            Como funciona?
        </h2>
        <p class="mt-3 text-slate-400">
            Um processo simples, rápido e preparado para encomendas online.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-pink-500 font-black">
                1
            </div>
            <h3 class="mb-3 text-xl font-black">Escolhe o design</h3>
            <p class="text-slate-400">
                Usa uma imagem do catálogo ou uma imagem personalizada.
            </p>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-500 font-black">
                2
            </div>
            <h3 class="mb-3 text-xl font-black">Personaliza</h3>
            <p class="text-slate-400">
                Escolhe cor, tamanho e quantidade antes de adicionar ao carrinho.
            </p>
        </div>

        <div class="rounded-3xl border border-white/10 bg-white/5 p-8">
            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500 font-black">
                3
            </div>
            <h3 class="mb-3 text-xl font-black">Finaliza a encomenda</h3>
            <p class="text-slate-400">
                Faz checkout, simula o pagamento e acompanha o estado da encomenda.
            </p>
        </div>
    </div>
</section>

@endsection