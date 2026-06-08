@extends('layouts.funshirt')

@section('title', $image->name . ' - FunShirt')

@section('content')

<section class="border-b border-white/10 bg-slate-900">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-pink-400 hover:text-pink-300">
            ← Voltar ao catálogo
        </a>

        <div class="mt-6">
            <p class="mb-3 text-sm font-bold uppercase tracking-widest text-pink-400">
                Personalizar t-shirt
            </p>

            <h1 class="text-4xl font-black tracking-tight md:text-5xl">
                {{ $image->name }}
            </h1>

            <p class="mt-4 max-w-2xl text-slate-400">
                Escolhe a cor, o tamanho e a quantidade antes de adicionar ao carrinho.
            </p>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-12">

    @if($errors->any())
        <div class="mb-8 rounded-3xl border border-red-500/30 bg-red-500/10 p-6 text-red-200">
            <p class="mb-2 font-bold">Corrige os seguintes erros:</p>

            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">

        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl">
            <div class="relative flex min-h-[520px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-slate-900 p-8">

                <div class="absolute left-6 top-6 rounded-full bg-slate-950/80 px-4 py-2 text-xs font-bold text-slate-300 backdrop-blur">
                    {{ $image->category?->name ?? 'Sem categoria' }}
                </div>

                @if($image->image_url)
                    <img
                        src="{{ asset('storage/tshirt_images/' . $image->image_url) }}"
                        alt="{{ $image->name }}"
                        class="max-h-[420px] object-contain drop-shadow-2xl"
                    >
                @else
                    <div class="text-center text-slate-500">
                        <p class="text-lg font-bold">Sem imagem</p>
                        <p class="text-sm">Esta imagem ainda não tem ficheiro associado.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl">

            <div class="mb-8">
                <h2 class="text-3xl font-black">
                    {{ $image->name }}
                </h2>

                <p class="mt-4 leading-7 text-slate-400">
                    {{ $image->description ?? 'Sem descrição disponível.' }}
                </p>
            </div>

            <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-3xl border border-pink-400/20 bg-pink-500/10 p-5">
                    <p class="text-sm text-pink-200">Preço unitário</p>
                    <p class="mt-2 text-3xl font-black text-white">
                        {{ number_format($price->unit_price_catalog, 2, ',', '.') }} €
                    </p>
                </div>

                <div class="rounded-3xl border border-cyan-400/20 bg-cyan-500/10 p-5">
                    <p class="text-sm text-cyan-200">Desconto quantidade</p>
                    <p class="mt-2 text-lg font-black text-white">
                        {{ number_format($price->unit_price_catalog_discount, 2, ',', '.') }} €
                    </p>
                    <p class="mt-1 text-xs text-slate-400">
                        a partir de {{ $price->qty_discount }} unidades
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('cart.add') }}" class="space-y-6">
                @csrf

                <input type="hidden" name="tshirt_image_id" value="{{ $image->id }}">

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-300">
                        Cor da t-shirt
                    </label>

                    <select
                        name="color_code"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white focus:border-pink-400 focus:ring-pink-400"
                        required
                    >
                        <option value="">Escolhe uma cor</option>

                        @foreach($colors as $color)
                            <option value="{{ $color->code }}" {{ old('color_code') == $color->code ? 'selected' : '' }}>
                                {{ $color->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-300">
                        Tamanho
                    </label>

                    <select
                        name="size"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white focus:border-pink-400 focus:ring-pink-400"
                        required
                    >
                        <option value="">Escolhe um tamanho</option>

                        @foreach(['XS', 'S', 'M', 'L', 'XL'] as $size)
                            <option value="{{ $size }}" {{ old('size') == $size ? 'selected' : '' }}>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-300">
                        Quantidade
                    </label>

                    <input
                        type="number"
                        name="qty"
                        min="1"
                        value="{{ old('qty', 1) }}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-4 text-white focus:border-pink-400 focus:ring-pink-400"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-2xl bg-pink-500 px-6 py-4 text-lg font-black text-white shadow-xl shadow-pink-500/30 hover:bg-pink-400"
                >
                    Adicionar ao carrinho
                </button>
            </form>

        </section>

    </div>
</section>

@endsection